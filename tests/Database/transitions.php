<?php

use App\Identity\Factors;
use App\Identity\Role;
use App\Identity\Sessions;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

if (! isset($parallel,$legacyUser,$otp) || ! app()->environment('testing')) {
    exit(2);
}
$member = fn ($mfa = false, $role = Role::Member) => User::factory()->create(['role' => $role, 'totp_secret' => $mfa ? $otp->generateSecretKey(32) : null]);
$http = fn ($path, $body = [], $session = [], $method = 'POST') => ['http', ['url' => $path, 'body' => $body, 'session' => $session, 'method' => $method]];
$grant = function (User $user) {
    $ref = (string) Str::uuid();
    DB::table('identity_sessions')->insert(['reference' => $ref, 'user_id' => $user->id, 'version' => $user->auth_version, 'mfa' => (bool) $user->totp_secret, 'browser' => 'fixture', 'seen' => time()]);

    return [auth()->guard()->getName() => $user->id, 'identity_ref' => $ref, 'auth.password_confirmed_at' => time()];
};
$challenge = fn (User $user, string $code) => $http('/challenge', compact('code'), ['challenge' => [$user->id, $user->auth_version, time() + 300]]);
$denials = function ($target, $event) {
    return DB::table('identity_events')->where('target', $target->id)->where('event', $event)->where('outcome', 'denied')->count();
};
foreach (['login', 'challenge'] as $event) {
    $account = $member(true);
    $job = $event === 'login' ? $http('/login', ['email' => $account->email, 'password' => Str::random(32)]) : $challenge($account, 'invalid');
    $jobs = array_fill(0, 7, $job);
    if ($event === 'login') {
        $jobs[2][1]['body']['email'] = strtoupper($account->email);
    }
    $results = $parallel($jobs);
    $used = $denials($account, $event);
    $limited = $denials($account, $event.'.limit');
    checkDatabase($used === 5 && $limited === 2 && $results === array_fill(0, 7, 'invalid') && ! DB::table('identity_sessions')->where('user_id', $account->id)->exists(), "HTTP $event limit 5 submitted 7 reserved $used refused $limited grants 0");
}
foreach (['otp', 'backup'] as $mode) {
    $account = $member(true);
    $code = $mode === 'otp' ? $otp->getCurrentOtp($account->totp_secret) : Factors::issue($account)[0];
    $account->save();
    $results = $parallel(array_fill(0, 2, $challenge($account, $code)));
    checkDatabase($results === ['invalid', 'signed'] && Sessions::active($account)->count() === 1, "HTTP $mode single-use challenge");
}

$pending = function (User $account, string $email) use ($http, $grant) {
    $token = Str::random(64);
    $account->pending_email = $email;
    $account->pending_digest = hash('sha256', $email.'|'.$token);
    $account->save();
    $link = URL::temporarySignedRoute('email.replace', now()->addHour(), ['id' => $account->id, 'token' => $token]);

    return [$http($link, ['password' => 'password'], $grant($account)), $http($link, ['password' => 'password'], $grant($account))];
};
$account = $member();
$results = $parallel($pending($account, 'confirmation@example.test'));
checkDatabase(in_array($results, [['changed', 'forbidden'], ['changed', 'guest']], true) && $account->refresh()->email === 'confirmation@example.test' && ! $account->pending_digest && $account->auth_version === 2, 'HTTP email confirmation one commit');
$account = $member();
$address = 'contested@example.test';
$results = $parallel([$pending($account, $address)[0], $http('/register', array_replace($fields, ['email' => $address]))]);
$owner = User::query()->where('email_key', User::keyFor($address))->sole();
checkDatabase($results === ($owner->id === $account->id ? ['changed', 'guest'] : ['conflict', 'guest']) && User::query()->whereKey($account->id)->exists(), 'HTTP registration versus confirmation unique owner');

$operator = fn ($actor, $target, $action) => ['operator', ['id' => $actor->id, 'target' => $target->id, 'op' => $action, 'password' => 'password', 'code' => $otp->getCurrentOtp($actor->totp_secret)]];
$write = fn ($user, $session) => $http('/profile', ['name' => 'Forbidden write', 'email' => $user->email], $session, 'PATCH');
foreach (['assign', 'suspend', 'revoke'] as $op) {
    $target = $member($op === 'assign');
    $session = $grant($target);
    $first = $op === 'suspend' ? $http('/login', ['email' => $target->email, 'password' => 'password']) : $write($target, $session);
    $first[1]['pause'] = true;
    $other = $op === 'revoke' ? $http('/security/sessions/'.$session['identity_ref'], [], $grant($target), 'DELETE') : $operator($member(true, Role::Super), $target, $op);
    $other[1]['resume'] = true;
    $results = $parallel([$first, $other]);
    $expected = match ($op) {
        'assign' => ['accepted', 'forbidden'],'suspend' => ['accepted', 'invalid'],'revoke' => ['forbidden', 'revoked']
    };
    checkDatabase($results === $expected && $target->refresh()->name !== 'Forbidden write' && ! DB::table('identity_sessions')->where('reference', $session['identity_ref'])->exists(), "HTTP $op during request rechecks account and grant");
    if ($op === 'revoke') {
        checkDatabase($parallel([$http('/security', [], $session, 'GET')]) === ['guest'], 'HTTP subsequent request rejects revoked grant');
    }
}
// Leave only this synthetic pair effective within the disposable fixture.
DB::table('users')->where('role', Role::Super->value)->update(['suspended_at' => now()]);
$a = $member(true, Role::Super);
$b = $member(true, Role::Super);
$results = $parallel([$operator($a, $b, 'suspend'), $operator($b, $a, 'suspend')]);
checkDatabase($results === ['accepted', 'denied'] && User::query()->where('role', Role::Super->value)->whereNull('suspended_at')->count() === 1, 'opposing suspensions preserve last super');

$query = Sessions::active($legacyUser)->orderByDesc('seen');
$explain = DB::getDriverName() === 'sqlite' ? 'EXPLAIN QUERY PLAN ' : 'EXPLAIN ';
foreach (DB::select($explain.$query->toSql(), $query->getBindings()) as $row) {
    echo 'PLAN '.($row->detail ?? ($row->type.' '.($row->possible_keys ?? 'none').' '.($row->key ?? 'none')))."\n";
}

if (DB::getDriverName() === 'sqlite') {
    checkDatabase(str_contains(DB::select($explain.$query->toSql(), $query->getBindings())[0]->detail, 'active_grants'), 'indexed grant lookup');
} else {
    checkDatabase(collect(Schema::getIndexes('identity_sessions'))->contains(fn ($index) => $index['columns'][0] === 'user_id'), 'indexed grant lookup');
}
$actor = $member(true, Role::Security);
$target = $member();
$attempt = $operator($actor, $target, 'suspend');
$attempt[1]['password'] = Str::random(32);
$outcomes = $parallel(array_fill(0, 7, $attempt));
checkDatabase($outcomes === array_fill(0, 7, 'denied') && $denials($target, 'operator.denied') === 5 && $denials($target, 'operator.limit') === 2 && ! $target->refresh()->suspended_at, 'operator limit 5 submitted 7 reserved 5 refused 2 no suspension');

// Hub requests use the same independently booted kernel and disposable sessions.
$owner = $member();
$peer = $member();
$input = ['purpose' => 'personal', 'interests' => ['commerce', 'commerce']];
$otherInput = ['purpose' => 'learning', 'interests' => ['training']];
$results = $parallel([$http('/hub/onboarding', $input, $grant($owner)), $http('/hub/onboarding', $otherInput, $grant($owner))]);
$prefs = DB::table('member_preferences')->where('user_id', $owner->id);
$row = $prefs->sole();
checkDatabase($results === ['hub', 'hub'] && in_array([$row->purpose, json_decode($row->interests, true)], [['personal', ['commerce']], ['learning', ['training']]], true), 'Hub concurrent first saves produce one coherent record');
foreach ([$owner->id, 99999999] as $id) {
    try {
        DB::table('member_preferences')->insert(['user_id' => $id]);
        throw new RuntimeException('Preference constraint missing');
    } catch (QueryException $error) {
        checkDatabase((string) $error->getCode() === '23000', $id === $owner->id ? 'Hub unique owner' : 'Hub missing parent rejected');
    }
}
$patch = fn ($body, $grantData) => $http('/hub/settings/preferences', $body, $grantData, 'PATCH');
$results = $parallel([$patch(['user_id' => $owner->id] + $input, $grant($peer)), $patch(['interests' => ['invalid']], $grant($peer))]);
checkDatabase($results === ['invalid', 'invalid'] && ! DB::table('member_preferences')->where('user_id', $peer->id)->exists() && DB::table('member_preferences')->count() === 1, 'Hub rejects foreign IDs and unknown interests');
$session = $grant($peer);
$first = $patch($input, $session);
$first[1]['pause'] = true;
$second = $http('/security/sessions/'.$session['identity_ref'], [], $grant($peer), 'DELETE');
$second[1]['resume'] = true;
checkDatabase($parallel([$first, $second]) === ['forbidden', 'revoked'] && DB::table('member_preferences')->count() === 1, 'Hub rechecks revocation during preference save');
checkDatabase($parallel([$patch($input, $grant($peer))]) === ['saved'] && json_decode(DB::table('member_preferences')->where('user_id', $peer->id)->value('interests'), true) === ['commerce'] && DB::table('member_preferences')->where('user_id', $owner->id)->sole() == $row, 'Hub deduplicates interests and isolates owners');
DB::table('solutions')->insert([
    ['name' => 'Hidden Fixture', 'slug' => 'unlisted', 'category' => 'Education', 'overview' => '100%_\\', 'status' => 'inactive'],
    ['name' => 'Literal Fixture', 'slug' => 'literal', 'category' => 'Education', 'overview' => '100%_\\', 'status' => 'active'],
]);
foreach ([
    ['/hub/apps?sort=az', 200, 'Demo Suite', 'Hidden Fixture'],
    ['/hub/apps?category=Education&q=100%25%5F%5C', 200, 'Literal Fixture', 'Demo Suite'],
    ['/hub/apps?q=description', 200, 'Demo Suite', 'Literal Fixture'],
    ['/hub/apps/unlisted', 404, '', 'Hidden Fixture'],
    ['/hub/apps/demo', 200, 'Reporting', 'unapproved.invalid'],
] as [$path,$code,$contains,$excludes]) {
    $job = $http($path, [], $grant($owner), 'GET');
    $job[1]['expect'] = [$code, $contains, $excludes];
    checkDatabase($parallel([$job]) === ['checked'], 'Hub HTTP '.$path);
}

require __DIR__.'/marketplace.php';
require __DIR__.'/recommendations.php';
