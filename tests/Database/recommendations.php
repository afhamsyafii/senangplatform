<?php

use App\Identity\Role;
use App\Services\Recommendations;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

if (! isset($legacy,$member,$parallel,$id,$grant,$http,$interleave,$otp) || ! app()->environment('testing')) {
    exit(2);
}
$reader = $member();
$staffJob = function ($action, $input) use ($member, $otp) {
    $operator = $member(true, $action === 'activate' ? Role::Security : Role::Applications);

    return ['govern', ['id' => $operator->id, 'code' => $otp->getCurrentOtp($operator->totp_secret), 'operation' => $action, 'input' => $input]];
};
$map = ['solution' => $id, 'revision' => 0, 'interests' => ['finance', 'training'], 'industries' => ['education'], 'featured' => true, 'order' => 0];
checkDatabase($parallel([$staffJob('map', $map), $staffJob('map', ['order' => 1] + $map)]) === ['accepted', 'denied'] && DB::table('recommendation_mappings')->count() === 1, '06 concurrent taxonomy revisions reject stale edit');
$proposal = ['interest' => 5, 'industry' => 3, 'featured' => 1, 'reason' => 'Synthetic'];
$state = DB::table('recommendation_state');
$current = $state->sole()->rule_id;
checkDatabase($parallel([$staffJob('propose', $proposal), $staffJob('propose', $proposal)]) === ['accepted', 'accepted'] && $state->sole()->rule_id === $current, '06 concurrent rule proposals stay pending');
$pending = fn () => DB::table('recommendation_rules')->whereNull('activated_at')->orderBy('id')->pluck('id');
$activate = fn ($version) => $staffJob('activate', ['current' => $state->sole()->rule_id, 'version' => $version]);
$both = $pending();
checkDatabase($parallel([$activate($both[0]), $activate($both[1])]) === ['accepted', 'denied'] && $pending()->count() === 1 && $state->sole()->rule_id !== $current, '06 concurrent activation one current version');
$jobs = fn ($verb, $all = false) => $http('/hub/recommendations/'.($all ? '' : "$id/").'dismissed', [], $grant($reader), $verb);
$rows = DB::table('recommendation_dismissals')->where('user_id', $reader->id);
checkDatabase($parallel([$jobs('PUT'), $jobs('PUT')]) === ['controlled', 'controlled'] && $rows->count() === 1, '06 same dismissal concurrent idempotence');
foreach ([$id, 99999999] as $ref) {
    try {
        DB::table('recommendation_dismissals')->insert(['user_id' => $reader->id, 'solution_id' => $ref, 'dismissed_at' => now()]);
        throw new RuntimeException('Invalid dismissal accepted');
    } catch (QueryException $e) {
        checkDatabase((string) $e->getCode() === '23000', $ref === $id ? '06 unique relationship' : '06 solution foreign key');
    }
}
checkDatabase($parallel([$jobs('DELETE'), $jobs('PUT')]) === ['controlled', 'controlled'] && $rows->count() <= 1, '06 concurrent restore and dismiss');
checkDatabase($parallel([$jobs('DELETE', true), $jobs('PUT')]) === ['controlled', 'controlled'] && $rows->count() <= 1, '06 concurrent restore all and dismiss');
$parallel([$jobs('DELETE', true)]);
$session = $grant($reader);
checkDatabase($interleave($http("/hub/recommendations/$id/dismissed", [], $session, 'PUT'), $http('/security/sessions/'.$session['identity_ref'], [], $grant($reader), 'DELETE')) === ['forbidden', 'revoked'] && ! $rows->exists(), '06 session revoked before dismissal');
$pref = fn ($data) => $http('/hub/settings/preferences', $data, $grant($reader), 'PATCH');
$parallel([$pref(['interests' => ['finance', 'training'], 'industry' => 'education'])]);
$evaluate = function ($writer) use ($parallel, $reader, $id) {
    $writer[1] += ['resume' => true, 'duringRead' => true];

    return $parallel([['rank', ['member' => $reader->id, 'solution' => $id]], $writer]);
};
checkDatabase($evaluate($activate($pending()->first())) === ['accepted', 'snapshot'] && ! $pending()->count(), '06 activation during ranking');
$read = fn () => Recommendations::forMember($reader);
checkDatabase($evaluate(['fixture-change', ['app' => $id]]) === ['accepted', 'snapshot'] && $read()['items']->isEmpty(), '06 unpublish during ranking then excluded');
DB::table('solutions')->where('id', $id)->update(['status' => 'active']);
checkDatabase($evaluate($pref([])) === ['saved', 'snapshot'] && ! $read()['matched'], '06 preference clearing during ranking then fallback');
$expected = [];
foreach (['beta', 'Alpha', 'alpha'] as $n => $name) {
    $slug = "sorting-$n";
    $key = DB::table('solutions')->insertGetId(['slug' => $slug, 'name' => $name, 'category' => 'Learning']);
    $expected[] = $key;
    DB::table('recommendation_mappings')->insert(['solution_id' => $key, 'slug' => $slug, 'interests' => '[]', 'industries' => '[]', 'featured' => 1, 'retired' => 0, 'display_order' => 2, 'actor' => $reader->id, 'created_at' => now()]);
}
checkDatabase($read()['items']->pluck('id')->all() === [$id, $expected[1], $expected[2], $expected[0]], '06 stable case folding and ID tie regardless of collation');
