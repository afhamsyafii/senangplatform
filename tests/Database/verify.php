<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

function checkDatabase(bool $ok, string $label): void
{
    if (! $ok) {
        throw new RuntimeException($label);
    }
    echo "PASS $label\n";
}

function runMigration(string $command, array $args = []): void
{
    if (Artisan::call($command, $args) !== 0) {
        throw new RuntimeException(Artisan::output());
    }
}

$legacy = $argv[1] ?? '';
$db = DB::connection();
checkDatabase(app()->environment('testing') && is_dir($legacy) && ! $db->getConfig('url')
    && $db->getDatabaseName() === getenv('DB_DATABASE')
    && ($db->getDatabaseName() === dirname($legacy, 2).'/check.sqlite' ||
    ($db->getDatabaseName() === 'phase01a_check' && $db->getConfig('host') === '127.0.0.1' && $db->getConfig('username') === 'fixture'))
    && Schema::getTableListing() === [], 'empty isolated target');
echo $db->getPdo()->getAttribute(PDO::ATTR_SERVER_VERSION)."\n";
$fixtures = require __DIR__.'/fixtures.php';
$ledger = fn () => DB::table('migrations')->orderBy('migration')->pluck('migration')->all();
$names = array_map(fn ($path) => basename($path, '.php'), glob("$legacy/*.php"));
$verify = function () use ($fixtures, $ledger, $names) {
    runMigration('migrate:status');
    checkDatabase($ledger() === [...$names, '2026_04_01_000001_extend_identity', '2026_04_01_000002_create_identity_attempts', '2026_04_01_000003_index_sqlite_grants', '2026_04_02_000001_create_member_preferences', '2026_04_03_000001_create_marketplace', '2026_04_04_000001_extend_launch_audit', '2026_04_05_000001_create_recommendations'], 'complete original ledger');
    foreach (array_keys($fixtures) as $table) {
        checkDatabase(Schema::hasTable($table), $table);
    }
    foreach (['menu_items' => 3, 'solution_videos' => 2, 'pricing_plans' => 1, 'solution_features' => 1] as $table => $count) {
        checkDatabase(count(Schema::getForeignKeys($table)) === $count, "FK count $table");
    }
};
$seed = function () use ($fixtures) {
    foreach ($fixtures as $table => $rows) {
        foreach ($rows as $row) {
            if ($table === 'users' && ! Schema::hasColumn('users', 'email_key')) {
                unset($row['email_key']);
            }
            DB::table($table)->insert($row);
        }
    }
};
$snapshot = function () use ($fixtures) {
    static $columns = [];
    foreach (array_keys($fixtures) as $t) {
        $columns[$t] ??= Schema::getColumnListing($t);
    }

    return json_encode(array_map(fn ($t) => DB::table($t)->select($columns[$t])->orderBy('id')->get()->all(), array_keys($fixtures)), JSON_THROW_ON_ERROR);
};
$rollback = function () {
    runMigration('migrate:reset');
    checkDatabase(Schema::getTableListing(null, false) === ['migrations'] && DB::table('migrations')->count() === 0, 'full rollback');
};
runMigration('migrate');
$verify();
$seed();
// Rehearse an upgrade of a populated Phase 05 identity ledger on the guarded fixture.
runMigration('migrate:rollback', ['--step' => 2]);
DB::table('identity_events')->insert(['event' => 'login', 'outcome' => 'success', 'occurred_at' => now()]);
$previous = (array) DB::table('identity_events')->sole();
runMigration('migrate');
checkDatabase((array) DB::table('identity_events')->sole() == $previous + ['solution_id' => null, 'version_id' => null], '05A existing audit preserved with nullable context');
runMigration('migrate:rollback', ['--step' => 1]);
DB::table('member_preferences')->insert(['user_id' => 1, 'industry' => 'education']);
runMigration('migrate');
$oldPreference = DB::table('member_preferences')->sole();
checkDatabase($oldPreference->industry === 'education' && $oldPreference->personalised == 1 && DB::table('recommendation_mappings')->doesntExist(), '06 populated upgrade without inferred mappings');
$rollback();
runMigration('migrate');
$verify();
$rollback();

// Old SQLite accepted forward references. Use the old bodies parent-first
// on strict engines to model a completed, valid pre-existing ledger.
$paths = glob("$legacy/*.php");
if ($db->getDriverName() === 'mysql') {
    foreach ([['menu_items', 'pages'], ['solution_videos', 'video_categories']] as [$child,$parent]) {
        $i = array_key_first(array_filter($paths, fn ($p) => str_contains($p, "create_$child")));
        [$paths[$i],$paths[$i + 1]] = [$paths[$i + 1], $paths[$i]];
    }
}
foreach ($paths as $path) {
    runMigration('migrate', ['--realpath' => true, '--path' => [$path]]);
}
$seed();
$before = $snapshot();
$collision = DB::table('users')->insertGetId(['name' => 'Duplicate', 'email' => ' MEMBER@example.test', 'password' => $fixtures['users'][0]['password']]);
try {
    (require database_path('migrations/2026_04_01_000001_extend_identity.php'))->up();
    throw new LogicException('collision accepted');
} catch (RuntimeException $error) {
    checkDatabase(str_contains($error->getMessage(), 'collision') && ! Schema::hasColumn('users', 'email_key'), 'collision blocks before DDL');
}
DB::table('users')->where('id', $collision)->delete();
runMigration('migrate');
runMigration('migrate');
$verify();
checkDatabase($before === $snapshot(), 'upgrade preserves every fixture row and value');
foreach ([['users', $fixtures['users'][0]], ['menu_items', ['menu_id' => 1, 'item_name' => 'bad', 'page_id' => 999]], ['solution_videos', array_replace($fixtures['solution_videos'][0], ['category_id' => 999])]] as [$table,$bad]) {
    try {
        DB::table($table)->insert($bad);
        throw new RuntimeException("accepted invalid $table");
    } catch (QueryException $e) {
        checkDatabase($e->getCode() === '23000' || $e->getCode() === 23000, "constraint $table");
    }
}
DB::beginTransaction();
DB::table('pages')->delete();
checkDatabase(DB::table('menu_items')->whereNull('page_id')->count() === 2, 'page null-on-delete');
DB::table('menu_items')->where('id', 1)->delete();
checkDatabase(DB::table('menu_items')->count() === 0, 'nested cascade');
DB::table('video_categories')->delete();
checkDatabase(DB::table('solution_videos')->count() === 0, 'category cascade');
DB::table('solutions')->delete();
checkDatabase(DB::table('pricing_plans')->count() === 0 && DB::table('solution_features')->count() === 0, 'solution cascade');
DB::rollBack();
checkDatabase($before === $snapshot(), 'transaction rollback');

// Reuse only the guarded disposable target after the legacy data checks pass.
if ($db->getDriverName() === 'mysql') {
    require __DIR__.'/public.php';
}

require __DIR__.'/identity.php';
touch(dirname($legacy, 2).'/verified');
