<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Included only by verify.php, after the original 63 guarded checks.
if (! isset($db,$fixtures,$app) || ! $app->environment('testing') || $db->getDatabaseName() !== 'phase01a_check') {
    throw new LogicException('Use tests/Database/verify.sh with a disposable Docker engine.');
}

$settings = $db->selectOne('SELECT @@collation_connection AS collation_name, @@sql_mode AS sql_mode');
echo "Connection: {$settings->collation_name}, {$settings->sql_mode}\n";
if ($settings->collation_name !== 'utf8mb4_unicode_ci' || ! str_contains($settings->sql_mode, 'STRICT_')) {
    throw new RuntimeException('Expected a strict utf8mb4_unicode_ci connection');
}

$kernel = $app->make(Kernel::class);
$visit = function (string $path, array $present = [], array $absent = [], int $status = 200) use ($kernel): string {
    $request = Request::create('http://localhost'.$path);
    $response = $kernel->handle($request);
    $kernel->terminate($request, $response);
    $html = $response->getContent();
    if ($response->getStatusCode() !== $status) {
        throw new RuntimeException("$path returned ".$response->getStatusCode());
    }
    foreach ($present as $needle) {
        if (! str_contains($html, $needle)) {
            throw new RuntimeException("$path missing $needle");
        }
    }
    foreach ($absent as $needle) {
        if (str_contains($html, $needle)) {
            throw new RuntimeException("$path exposed $needle");
        }
    }
    echo "HTTP PASS $status $path\n";

    return $html;
};

$db->beginTransaction();
try {
    $product = fn (array $fields) => DB::table('solutions')->insertGetId(array_replace($fixtures['solutions'][0], $fields));
    $other = $product(['name' => 'Alpha Desk', 'slug' => 'alpha', 'overview' => 'Special 100% tax_code']);
    $hidden = $product(['name' => 'Hidden tool', 'slug' => 'hidden', 'status' => 'inactive']);
    $product(['name' => 'Outside', 'slug' => 'outside', 'category' => 'Commerce']);
    foreach (['admin', 'hub', 'bad.slug'] as $slug) {
        $product(['name' => 'Restricted tool', 'slug' => $slug]);
    }
    foreach (range(1, 13) as $i) {
        $product(['name' => 'Same Title', 'slug' => 'same-'.$i, 'category' => 'Units']);
    }
    $topic = DB::table('video_categories')->insertGetId(['name' => 'More', 'slug' => 'more']);
    foreach ([
        ['solution_id' => $other, 'category_id' => $topic, 'title' => 'Second lesson'],
        ['solution_id' => $hidden, 'title' => 'Hidden lesson'],
        ['status' => 'inactive', 'title' => 'Private lesson'],
    ] as $fields) {
        DB::table('solution_videos')->insert(array_replace($fixtures['solution_videos'][0], $fields));
    }
    $excluded = ['Restricted tool', 'Hidden tool', 'Hidden lesson', 'Private lesson'];
    $visit('/', ['Demo Suite', 'Alpha Desk', '/page/about'], $excluded);
    $visit('/platforms', ['Demo Suite', 'Alpha Desk', 'Outside'], $excluded);
    $visit('/platforms?q=dEMo+SuITE', ['/platforms/demo'], ['Alpha Desk']);
    $visit('/platforms?q=sPeCiAL', ['Alpha Desk'], ['Demo Suite']);
    foreach (['%25', '_'] as $literal) {
        $visit('/platforms?q='.$literal, ['Alpha Desk'], ['Demo Suite', 'Outside']);
    }
    $visit('/platforms?category=Education', ['Demo Suite', 'Alpha Desk'], ['Outside']);
    $visit('/platforms?category=Education&q=sample', ['Demo Suite'], ['Alpha Desk', 'Outside']);
    foreach (['az' => ['Alpha Desk', 'Demo Suite'], 'za' => ['Demo Suite', 'Alpha Desk']] as $sort => [$first,$last]) {
        $html = $visit('/platforms?category=Education&sort='.$sort, [$first, $last], $excluded);
        if (strpos($html, $first) >= strpos($html, $last)) {
            throw new RuntimeException("Incorrect $sort order");
        }
    }
    foreach ([1 => range(1, 12), 2 => [13]] as $page => $ids) {
        $html = $visit('/platforms?q=Same&category=Units&sort=az&page='.$page);
        preg_match_all('~/platforms/same-([0-9]+)"~', $html, $matches);
        if (array_map('intval', $matches[1]) !== $ids) {
            throw new RuntimeException("Unstable pagination on page $page");
        }
    }
    foreach (['hidden', 'admin', 'hub', 'bad.slug'] as $slug) {
        $visit('/platforms/'.$slug, [], $excluded, 404);
    }
    $visit('/platforms/demo', ['Reporting', 'RM 15.00', 'Alpha Desk', 'Lesson one'], [...$excluded, 'Outside']);
    $visit('/solutions', ['Alpha Desk', 'Demo Suite'], $excluded);
    $visit('/knowledge-centre', ['Lesson one', 'Second lesson'], $excluded);
    $visit('/knowledge-centre?topic='.$topic, ['Second lesson'], [...$excluded, 'Lesson one']);
    $visit('/knowledge-centre?platform=demo', ['Lesson one'], [...$excluded, 'Second lesson']);
    $visit('/demo/videos', ['Lesson one'], $excluded);
    $visit('/page/about', ['About our demo']);
    $visit('/sitemap.xml', ['/platforms/demo', '/demo/videos', '/page/about'], ['/platforms/hidden', '/platforms/admin', '/platforms/bad.slug']);
    DB::table('menu_items')->where('id', 1)->update(['visibility' => false]);
    $visit('/', [], ['/page/about']);
    DB::table('menu_items')->where('id', 1)->update(['visibility' => true]);
    foreach ([['is_active' => false], ['is_active' => true, 'deleted_at' => now()]] as $state) {
        DB::table('pages')->update($state);
        $visit('/page/about', [], ['About our demo'], 404);
        $visit('/', [], ['/page/about']);
        $visit('/sitemap.xml', [], ['/page/about']);
    }
} finally {
    $db->rollBack();
}
