<?php

use App\Identity\Role;
use App\Services\Registry;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

if (! isset($parallel,$member,$grant,$http,$operator,$otp,$legacy) || ! app()->environment('testing')) {
    exit(2);
}

$id = DB::table('solutions')->where('slug', 'demo')->sole()->id;
$owner = $member();
$apps = DB::table('user_applications')->where('user_id', $owner->id);
$save = fn ($name, $method) => $http("/hub/apps/$id/$name", [], $grant($owner), $method);
$jobs = [$save('saved', 'PUT'), $save('saved', 'PUT')];
checkDatabase($parallel($jobs) === ['changed', 'changed'] && $apps->count() === 1, 'Market concurrent save one row');
try {
    DB::table('user_applications')->insert(['solution_id' => $id, 'user_id' => $owner->id, 'saved_at' => now()]);
    throw new RuntimeException('Duplicate saved relationship');
} catch (QueryException $e) {
    checkDatabase((string) $e->getCode() === '23000', 'Market unique member application');
}
foreach (['saved', 'favourite'] as $kind) {
    $jobs = [$save('saved', 'DELETE'), $save($kind, 'PUT')];
    checkDatabase($parallel($jobs) === ['changed', 'changed'] && ($apps->count() === 0 || (bool) $apps->sole()->favourite === ($kind === 'favourite')), "Market remove versus $kind coherent");
}
$proposal = ['website' => 'https://launch.example.test/', 'launch' => 'https://launch.example.test/open', 'reason' => 'Fixture', 'evidence' => 'Synthetic review', 'provider' => 'Fixture publisher', 'access' => 'account'];
$registry = function ($action, $data) use ($member, $otp, $id) {
    $staff = $member(true, $action === 'propose' ? Role::Applications : Role::Security);

    return ['registry', ['id' => $staff->id, 'code' => $otp->getCurrentOtp($staff->totp_secret), 'action' => $action, 'app' => $id, 'proposal' => $data]];
};
$versions = DB::table('destination_versions')->orderBy('id');
checkDatabase($parallel([$registry('propose', $proposal), $registry('propose', $proposal)]) === ['accepted', 'accepted'] && $versions->count() === 2, 'Market concurrent immutable proposals');
$reference = fn ($version) => ['version' => $version->id, 'digest' => Registry::digest($version)];
[$first,$second] = array_map($reference, $versions->get()->all());
$interleave = function ($paused, $other) use ($parallel) {
    $paused[1]['pause'] = true;
    $other[1]['resume'] = true;

    return $parallel([$paused, $other]);
};
checkDatabase($interleave($registry('approve', $second), ['fixture-change', ['app' => $id] + $second]) === ['accepted', 'denied'], 'Market changed proposal during approval denied');
checkDatabase($parallel([$registry('approve', $first), $registry('approve', $first)]) === ['accepted', 'denied'] && DB::table('registry_actions')->where('action', 'approve')->count() === 1, 'Market concurrent independent approval once');
checkDatabase($parallel([$registry('activate', $first)]) === ['accepted'], 'Market explicit activation');
require __DIR__.'/reviewed-metadata.php';
$launch = fn ($session) => $http("/hub/apps/$id/launch", ['version' => $first['version']], $session);
$events = DB::table('launch_events')->where('user_id', $owner->id);
checkDatabase($parallel([$launch($grant($owner)), $launch($grant($owner))]) === ['issued', 'issued'] && $events->count() === 2, 'Market concurrent redirects two committed events');
$browse = function ($url, $text) use ($owner, $http, $parallel, $grant) {
    $job = $http($url, [], $grant($owner), 'GET');
    $job[1]['expect'] = [200, $text, 'Hidden Fixture'];

    return $parallel([$job]) === ['checked'];
};
checkDatabase($browse('/hub/apps?provider=value%3AFixture%20publisher&access=account', 'Open application'), 'Market verified metadata query');
checkDatabase($browse('/hub/recent', 'Redirect issued'), 'Market grouped recent query');
checkDatabase($interleave($launch($grant($owner)), $http('/hub/recent', ['confirm' => 'yes'], $grant($owner), 'DELETE')) === ['cleared', 'issued'] && $events->count() === 1, 'Market clear before launch preserves later event');
$issued = DB::table('identity_events')->where(['actor' => $owner->id, 'target' => $owner->id, 'solution_id' => $id, 'version_id' => $first['version'], 'event' => 'redirect.issued', 'outcome' => 'success']);
checkDatabase($issued->count() === 3 && $events->count() === 1, '05A restricted context survives concurrent clear');
$session = $grant($owner);
checkDatabase($interleave($launch($session), $http('/security/sessions/'.$session['identity_ref'], [], $grant($owner), 'DELETE')) === ['forbidden', 'revoked'] && $events->count() === 1, 'Market session revoked during launch');
$target = $member();
checkDatabase($interleave($launch($grant($target)), $operator($member(true, Role::Super), $target, 'suspend')) === ['accepted', 'forbidden'] && DB::table('launch_events')->where('user_id', $target->id)->doesntExist(), 'Market suspension during launch');
checkDatabase($interleave($launch($grant($owner)), ['fixture-change', ['app' => $id]]) === ['accepted', 'forbidden'] && $events->count() === 1, 'Market unpublication during launch');
DB::table('solutions')->where('id', $id)->update(['status' => 'active']);
checkDatabase($interleave($launch($grant($owner)), $registry('revoke', $first)) === ['accepted', 'forbidden'] && $events->count() === 1, 'Market approval revoked during launch');
try {
    DB::table('launch_events')->insert(['user_id' => $owner->id, 'solution_id' => 9999999, 'version_id' => $first['version'], 'issued_at' => now()]);
    throw new RuntimeException('Invalid version relationship');
} catch (QueryException $e) {
    checkDatabase((string) $e->getCode() === '23000', 'Market composite version constraint');
}

checkDatabase($parallel([$save('saved', 'PUT')]) === ['changed'] && $browse('/hub/my-apps?category=Education&sort=az', 'Demo Suite'), 'Market saved category pagination');
checkDatabase($browse('/hub/discover', 'Education'), 'Market discovery grouping under strict SQL');

checkDatabase(DB::table('identity_events')->where(['actor' => $owner->id, 'solution_id' => $id, 'version_id' => $first['version'], 'event' => 'launch.denied', 'outcome' => 'denied'])->count() === 2, '05A unpublication and revoked review denials retain context');
checkDatabase($issued->count() === 3 && ! DB::table('identity_events')->where('event', 'login')->whereNotNull('solution_id')->exists(), '05A independent audit snapshots and unrelated identity events');
checkDatabase($browse('/hub/apps?provider=unknown&access=unknown', 'Demo Suite'), '05A revoked metadata falls back to unknown');
