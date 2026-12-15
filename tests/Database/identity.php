<?php

use App\Identity\Factors;
use App\Identity\Role;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;
use Symfony\Component\Process\Process;

if (! isset($legacy,$before) || ! app()->environment('testing')) {
    exit(2);
}
$root = dirname($legacy, 2);
$race = function (string $action, array $first, ?array $second = null) use ($root) {
    $workers = [];
    foreach ([$first, $second ?? $first] as $n => $payload) {
        $worker = new Process([PHP_BINARY, __DIR__.'/race.php', (string) $n], base_path(), ['RACE_DIR' => $root], json_encode([$action, $payload], JSON_THROW_ON_ERROR));
        $worker->start();
        $workers[] = $worker;
    }
    for ($i = 0; $i < 400 && (! file_exists("$root/ready0") || ! file_exists("$root/ready1")); $i++) {
        usleep(10000);
    }
    touch("$root/go");
    $results = [];
    foreach ($workers as $worker) {
        $worker->wait();
        if (! $worker->isSuccessful()) {
            throw new RuntimeException("worker $action failed ".$worker->getExitCode());
        }
        $results[] = $worker->getOutput();
    }
    sort($results);
    checkDatabase($results === ['accepted', 'denied'], "one winner in $action race");
    foreach (['ready0', 'ready1', 'go'] as $file) {
        unlink("$root/$file");
    }
};
$legacyUser = User::query()->firstOrFail();
checkDatabase($legacyUser->role === Role::Member && ! $legacyUser->hasVerifiedEmail() && $legacyUser->email_key === User::keyFor($legacyUser->email), 'legacy member default and canonical backfill');
try {
    DB::table('users')->where('id', $legacyUser->id)->update(['role' => 'invalid']);
    throw new RuntimeException('accepted invalid role');
} catch (QueryException) {
    checkDatabase(true, 'reject invalid role');
}
$password = Str::random(44);
$fields = ['email' => 'race@example.test', 'name' => 'Synthetic', 'password' => $password, 'password_confirmation' => $password, 'terms' => 'yes', 'version' => 'fixture'];
$race('register', $fields, array_replace($fields, ['email' => strtoupper($fields['email'])]));
$u = User::query()->where('email_key', User::keyFor($fields['email']))->sole();
checkDatabase($u->role === Role::Member && $u->accepted_at && ! $u->hasVerifiedEmail(), 'registration atomic acceptance');
$fields['token'] = Password::createToken($u);
$race('reset-password', $fields);
checkDatabase(! Password::tokenExists($u, $fields['token']) && DB::table('identity_sessions')->where('user_id', $u->id)->doesntExist(), 'reset consumes token and session');
$u->refresh();
$otp = new Google2FA;
$u->totp_secret = $otp->generateSecretKey(32);
$codes = Factors::issue($u);
$u->email_verified_at = now();
$u->saveOrFail();
checkDatabase(count(array_unique($u->recovery)) === 10 && ! in_array($codes[0], $u->recovery, true), 'distinct recovery digests');
$race('recovery', ['id' => $u->id, 'code' => $codes[0]]);
$race('totp', ['id' => $u->id, 'code' => $otp->getCurrentOtp($u->totp_secret)]);
$ref = (string) Str::uuid();
DB::table('identity_sessions')->insert(['reference' => $ref, 'user_id' => $u->id, 'version' => $u->auth_version, 'mfa' => true, 'browser' => 'fixture', 'seen' => time()]);
$race('revoke', ['id' => $u->id, 'ref' => $ref]);
$bootstrap = [];
foreach ([1, 2] as $i) {
    $candidate = User::factory()->create(['password' => Hash::make($password), 'totp_secret' => $otp->generateSecretKey(32)]);
    $bootstrap[] = ['id' => $candidate->id, 'password' => $password, 'code' => $otp->getCurrentOtp($candidate->totp_secret)];
}
$race('bootstrap', ...$bootstrap);
checkDatabase(User::query()->where('role', Role::Super->value)->count() === 1, 'single bootstrap');
DB::beginTransaction();
DB::table('identity_sessions')->insert(['reference' => $ref, 'user_id' => $u->id, 'version' => $u->auth_version, 'mfa' => true, 'browser' => 'fixture', 'seen' => time()]);
$u->delete();
checkDatabase(! DB::table('identity_sessions')->where('reference', $ref)->exists() && DB::table('identity_events')->where('target', $u->id)->exists(), 'session cascade and independent audit history');
DB::rollBack();
