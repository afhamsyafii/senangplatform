<?php

use App\Support\Destination;
use App\Support\EditorialHtml;
use Illuminate\Support\Facades\DB;

it('preserves approved editorial formatting and strips active content', function () {
    config(['platform.editorial_links' => ['https://docs.example.test/guide']]);
    $html = (string) EditorialHtml::render('<h2>Title</h2><p><em>Hi</em></p><ul><li>One</li></ul><table><tr><td>Cell</td></tr></table><a href="/about">About</a><a href="https://docs.example.test/guide">Guide</a><img src="/storage/demo.jpg" onerror="bad()"><a href="javascript:bad()">X</a><iframe src="/evil"></iframe><form><input></form><script>bad()</script><p style="position:fixed">OK</p>');
    expect($html)->toContain('<h2>Title', '<em>Hi', '<li>One', '<td>Cell', 'href="/about"', 'https://docs.example.test/guide', '/storage/demo.jpg')
        ->not->toContain('bad()', 'onerror', 'style=', 'iframe', 'form', 'input', 'script');
});

it('validates stored destinations independently of approval', function (string $url) {
    config(['platform.product_links' => ['demo' => [$url]], 'platform.editorial_links' => [$url]]);
    expect(Destination::product('demo', $url))->toBeNull()
        ->and(Destination::link($url))->toBeNull()
        ->and(Destination::image($url))->toBeNull();
})->with(['javascript:alert(1)', 'data:text/html,bad', '//host/path', 'https://user@host.test/', 'https://host.test:8443/', 'https://host.test/%2e%2e/', 'https://host.test/../admin', '/\\host', "https://host.test/\nfoo", 'http://example.test/']);

it('renders populated historical records safely without modifying them', function () {
    foreach (require base_path('tests/Database/fixtures.php') as $table => $rows) {
        foreach ($rows as $row) {
            DB::table($table)->insert($row);
        }
    }
    $html = '<h3>Safe heading</h3><script>unsafeMarker()</script><img src="javascript:unsafeMarker()">';
    DB::table('pages')->update(['page_content' => $html]);
    DB::table('solutions')->update(['solution_content' => $html, 'theme_color' => 'red; background:url(unsafeMarker)']);
    DB::table('pricing_plans')->update(['cta_url' => 'javascript:unsafeMarker()']);
    DB::table('menu_items')->where('id', 2)->update(['url' => 'javascript:unsafeMarker()']);
    DB::table('company_details')->update(['facebook' => 'javascript:unsafeMarker()']);
    $this->get('/')->assertOk()->assertSee('Website pending verification')->assertSee('Sample overview')->assertSee('data-tutorial')->assertDontSee('unsafeMarker')->assertDontSee('openVideo(');
    $this->get('/platforms/demo')->assertOk()->assertSee('Website pending verification')->assertSee('RM 15.00')->assertSee('Sample overview')->assertSee('data-tutorial')->assertSee('<h3>Safe heading</h3>', false)->assertDontSee('unsafeMarker')->assertDontSee('openVideo(');
    $this->get('/page/about')->assertOk()->assertSee('Safe heading')->assertDontSee('unsafeMarker');
    expect(DB::table('pages')->value('page_content'))->toBe($html);
    config(['platform.product_links' => ['demo' => ['https://unapproved.invalid/']]]);
    $this->get('/demo/videos')->assertOk()->assertSee('rel="noopener noreferrer"', false)->assertSee('https://unapproved.invalid/')->assertSee('youtube-nocookie.com/embed/abcdefghijk');
    DB::table('solution_videos')->update(['video_url' => "x');unsafeMarker()"]);
    foreach (['/', '/demo/videos'] as $url) {
        $this->get($url)->assertOk()->assertDontSee('unsafeMarker')->assertDontSee('data-tutorial');
    }
    expect(Destination::product('senang-brain', 'https://unapproved.invalid/'))->toBeNull();
});

it('allows only known tutorial formats and local media', function () {
    expect(Destination::video('vimeo', 'https://vimeo.com/123'))->toBe('https://player.vimeo.com/video/123')
        ->and(Destination::video('upload', 'videos/sample.mp4'))->toBe('/storage/videos/sample.mp4')
        ->and(Destination::video('upload', '../sample.mp4'))->toBeNull()
        ->and(Destination::video('youtube', 'https://invalid.example/watch?v=abcdefghijk'))->toBeNull();
});
