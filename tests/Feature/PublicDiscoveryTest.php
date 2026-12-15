<?php

use App\Models\Solutions;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    foreach (Arr::except(require base_path('tests/Database/fixtures.php'), ['visits']) as $table => $rows) {
        foreach ($rows as $row) {
            DB::table($table)->insert($row);
        }
    }
    Solutions::create(['slug' => 'hidden-product', 'name' => 'Hidden product', 'category' => 'Secret category', 'status' => 'inactive']);
    Solutions::create(['slug' => 'another', 'name' => 'Another Suite', 'category' => 'Education', 'overview' => 'Literal 100% under_score']);
});

it('publishes the guest journey and no launch, signup or tracking', function () {
    $this->get('/')->assertOk()->assertSee('Demo Suite')->assertSee('Coming in a future release.')
        ->assertSee('/platforms/demo')->assertDontSee('Hidden product')->assertDontSee('/register')
        ->assertDontSee('unapproved.invalid')->assertDontSee('analytics');
    foreach (['/launch/demo', '/hub', '/sso', '/register', '/privacy', '/terms', '/platforms/unknown'] as $url) {
        $this->get($url)->assertNotFound();
    }
    $this->get('/contact')->assertStatus(301)->assertRedirect(route('contact'));
    $this->assertDatabaseCount('visits', 0);
});

it('matches literal and normalised public search terms', function ($input, $present, $absent) {
    $this->get('/platforms?q='.urlencode($input))->assertOk()->assertSee($present)->assertDontSee($absent)->assertDontSee('Secret category');
})->with([
    ['  DEMO    Suite ', 'Demo Suite', 'Another Suite'],
    ['sample OVERVIEW', 'Demo Suite', 'Another Suite'],
    ['education', 'Another Suite', 'Hidden product'],
    ['%', 'Another Suite', 'Demo Suite'],
    ['_', 'Another Suite', 'Demo Suite'],
    ["' OR 1=1 --", 'No matching platforms', 'Demo Suite'],
]);

it('validates query bounds without redirect loops', function ($query) {
    $this->get('/platforms?'.$query)->assertStatus(422)->assertSee('Reset filters');
})->with(['sort=popular', 'page=0', 'q[]=a', 'category[]=hidden', 'q='.str_repeat('a', 101)]);

it('orders results predictably and preserves search and category on page changes', function () {
    $this->get('/platforms?sort=az')->assertSeeInOrder(['Another Suite', 'Demo Suite']);
    $this->get('/platforms?sort=za')->assertSeeInOrder(['Demo Suite', 'Another Suite']);
    $this->get('/platforms?category=Unknown')->assertSee('No platforms in this category');
    $this->get('/platforms?q=Suite&category=Unknown')->assertSee('No matching platforms');
    foreach (range(1, 13) as $id) {
        Solutions::create(['name' => 'Same Title', 'slug' => 'equal-'.$id, 'category' => 'Demo']);
    }
    $url = '/platforms?q=Same&category=Demo&sort=az';
    $this->get($url)->assertOk()->assertSee('/platforms/equal-12')->assertDontSee('/platforms/equal-13')
        ->assertSee('q=Same&amp;category=Demo&amp;sort=az&amp;page=2', false)->assertDontSee('/platforms/demo');
    $this->get($url.'&page=2')->assertOk()->assertSee('/platforms/equal-13')->assertDontSee('/platforms/equal-12');
});

it('keeps unpublished records out of all discovery surfaces', function () {
    DB::table('solutions')->where('slug', 'demo')->update(['status' => 'inactive']);
    foreach (['/', '/platforms', '/platforms/another', '/knowledge-centre', '/solutions', '/sitemap.xml'] as $url) {
        $this->get($url)->assertOk()->assertDontSee('Demo Suite')->assertDontSee('Lesson one')
            ->assertDontSee('/platforms/demo')->assertDontSee('hidden-product')->assertDontSee('Secret category');
    }
    foreach (['/platforms/demo', '/demo/videos', '/platforms/hidden-product'] as $url) {
        $this->get($url)->assertNotFound();
    }
    DB::table('solutions')->update(['status' => 'inactive']);
    $this->get('/platforms')->assertSee('No published platforms');
    $this->get('/')->assertSee('No platforms have been published yet.');
});

it('displays related published records and only approved product links', function () {
    config(['platform.editorial_links' => ['https://unapproved.invalid/']]);
    $this->get('/platforms/demo')->assertOk()->assertSee('Demo description')->assertSee('Reporting')
        ->assertSee('Standard')->assertSee('RM 15.00')->assertSee('RM 150.00')->assertSee('Lesson one')
        ->assertSee('Another Suite')->assertDontSee('Hidden product')->assertSee('Website pending verification.')
        ->assertDontSee('https://unapproved.invalid/')->assertDontSee('aria-label="View Platform — Demo Suite"', false);
    config(['platform.product_links' => ['demo' => ['https://unapproved.invalid/']]]);
    $this->get('/platforms/demo')->assertSee('href="https://unapproved.invalid/"', false)->assertSee('rel="noopener noreferrer"', false);
    $this->get('/platforms/another')->assertSee('Contact us about pricing')->assertDontSee('View Tutorials')->assertSee('class="mark', false);
    foreach (['pricing_plans', 'solution_features', 'solution_videos'] as $table) {
        DB::table($table)->update(['status' => 'inactive']);
    }
    $this->get('/platforms/demo')->assertDontSee('Reporting')->assertDontSee('RM 15.00')->assertDontSee('Lesson one');
    $this->get('/knowledge-centre')->assertDontSee('Lessons')->assertDontSee('Lesson one');
    $this->get('/sitemap.xml')->assertDontSee('/demo/videos');
});

it('restricts topics to published tutorials and searches by platform', function () {
    $this->get('/knowledge-centre?q=lesson&topic=1&platform=demo')->assertOk()->assertSee('Lesson one')->assertSee('/demo/videos');
    $this->get('/knowledge-centre?platform=another')->assertOk()->assertDontSee('Lesson one')->assertSee('No tutorials found');
    $this->get('/knowledge-centre?topic[]=2')->assertStatus(422);
});

it('excludes hidden CMS pages from navigation and the public index', function ($field, $value) {
    $this->get('/sitemap.xml')->assertOk()->assertSee('/page/about')->assertSee('/platforms/demo')->assertSee('/demo/videos')
        ->assertDontSee('/login')->assertDontSee('/register')->assertDontSee('/admin')->assertDontSee('/profile');
    DB::table('pages')->update([$field => $value]);
    $this->get('/page/about')->assertNotFound()->assertHeader('X-Frame-Options', 'DENY');
    $this->get('/')->assertDontSee('/page/about');
    $this->get('/sitemap.xml')->assertDontSee('/page/about');
})->with([['is_active', false], ['deleted_at', '2026-01-01 00:00:00']]);

it('serves distinct metadata and enforces public scripts under production settings', function () {
    config(['app.url' => 'https://localhost', 'app.debug' => false, 'session.secure' => true]);
    $this->app['env'] = 'production';
    $titles = [];
    foreach (['/', '/platforms', '/platforms/demo', '/solutions', '/about', '/knowledge-centre', '/faq', '/contact-us', '/page/about', '/demo/videos'] as $url) {
        $response = $this->get('https://localhost'.$url)->assertOk()->assertSee('property="og:description"', false)
            ->assertSee('rel="canonical" href="https://localhost'.$url.'"', false);
        expect($response->headers->get('Content-Security-Policy'))->toContain("script-src 'self'")->not->toContain('unsafe-inline', 'unsafe-eval');
        preg_match('~<title>(.*?)</title>~', $response->getContent(), $matches);
        $titles[] = $matches[1];
    }
    expect(array_unique($titles))->toHaveCount(10);
    $this->get('https://localhost/platforms?q=Demo')->assertSee('noindex,follow');
    $this->get('https://localhost/robots.txt')->assertSee('Sitemap: https://localhost/sitemap.xml');
});

it('uses trusted SEO origins, inert structured data and nonproduction indexing protection', function () {
    DB::table('solutions')->where('id', 1)->update(['overview' => '</script><script>alert("test")</script>', 'logo_path' => '../x.png']);
    $html = $this->get('/')->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertDontSee('<script>alert', false)->assertDontSee('../x.png')->getContent();
    preg_match('~<script type="application/ld\+json">(.*?)</script>~', $html, $match);
    expect(json_decode($match[1], true, 512, JSON_THROW_ON_ERROR)['@type'])->toBe('WebSite');
    $this->get('/robots.txt')->assertSee('Disallow: /');
    $this->get('/platforms?page=2')->assertSee('rel="canonical" href="'.rtrim(config('app.url'), '/').'/platforms?page=2"', false);
});
