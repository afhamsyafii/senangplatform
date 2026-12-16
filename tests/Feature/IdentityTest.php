<?php

use App\Identity\Administration;
use App\Identity\Notice;
use App\Identity\Role;
use App\Identity\Sessions;
use App\Models\User;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

function enrolledIdentity(Role $role = Role::Member): User
{
    return User::factory()->create(['role' => $role, 'totp_secret' => (new Google2FA)->generateSecretKey(32)]);
}
function freshOtp(User $u, int $offset = 0): string
{
    return (new Google2FA)->oathTotp($u->totp_secret, intdiv(now()->timestamp, 30) + $offset);
}
function syntheticSession(User $u, bool $mfa = false): string
{
    request()->setLaravelSession(app('session.store'));
    Sessions::bind(request(), $u, $mfa);

    return session('identity_ref');
}

it('requires current legal version and registration gates and ignores elevation fields', function () {
    config(['platform.registration' => true]);
    $this->get('/register')->assertNotFound();
    config(['platform.registration_ready' => true, 'platform.terms_version' => 'fixture']);
    $pass = str_repeat('愛', 80);
    $data = ['name' => 'Tester', 'email' => ' Case@Example.test ', 'password' => $pass, 'password_confirmation' => $pass, 'role' => 'super-admin', 'email_verified_at' => now(), 'version' => 'wrong'];
    $this->post('/register', $data)->assertSessionHasErrors(['terms', 'version']);
    $this->assertDatabaseCount('users', 0);
    $data['version'] = 'fixture';
    $data['terms'] = 'yes';
    $this->post('/register', $data)->assertRedirect('/login');
    $this->assertGuest();
    $u = User::query()->sole();
    expect($u->email)->toBe('case@example.test')->and($u->role)->toBe(Role::Member)->and($u->hasVerifiedEmail())->toBeFalse()
        ->and($u->terms_version)->toBe('fixture')->and($u->accepted_at)->not->toBeNull()->and($u->matches($pass))->toBeTrue()->and($u->matches($pass.'x'))->toBeFalse();
    $this->actingAs($u)->get('/security')->assertRedirect('/verify-email');
    $this->post('/logout');
    $this->post('/register', $data)->assertRedirect('/login');
    $this->assertDatabaseCount('users', 1);
});

it('enforces length without composition rules and migrates legacy bcrypt only with unambiguous credentials', function () {
    $u = User::factory()->create();
    $pass = str_repeat('p', 72);
    $hash = password_hash($pass, PASSWORD_BCRYPT);
    DB::table('users')->where('id', $u->id)->update(['password' => $hash]);
    $this->post('/login', ['email' => $u->email, 'password' => $pass.'x'])->assertSessionHasErrors('email');
    expect($u->refresh()->password)->toBe($hash);
    $this->post('/login', ['email' => strtoupper($u->email), 'password' => $pass])->assertRedirect('/dashboard');
    expect(password_get_info($u->refresh()->password)['algoName'])->toBe('argon2id');
    foreach ([14, 15] as $length) {
        $new = str_repeat('x', $length);
        $result = $this->put('/password', ['current_password' => $pass, 'password' => $new, 'password_confirmation' => $new]);
        if ($length === 14) {
            $result->assertSessionHasErrorsIn('updatePassword', 'password');
        } else {
            expect($u->refresh()->matches($new))->toBeTrue();
        }
    }
});

it('ignores external intended targets, rotates sessions and refuses persistent authentication', function () {
    $u = User::factory()->create();
    $this->withSession(['url.intended' => 'https://example.invalid']);
    $old = session()->getId();
    $this->post('/login', ['email' => $u->email, 'password' => 'password', 'remember' => 1])->assertRedirect('/dashboard')->assertCookieMissing(Auth::guard()->getRecallerName());
    expect(session()->getId())->not->toBe($old);
    $this->get('/profile')->assertHeader('Referrer-Policy', 'no-referrer')->assertDontSee(session()->getId());
    $this->post('/logout')->assertRedirect('/');
    expect(Sessions::active($u)->exists())->toBeFalse();
});

it('throttles canonical login attempts and denies suspended credentials generically', function () {
    $u = User::factory()->create(['suspended_at' => now()]);
    for ($i = 0; $i < 6; $i++) {
        $this->post('/login', ['email' => $i % 2 ? $u->email : strtoupper($u->email), 'password' => 'password'])->assertSessionHasErrors(['email' => __('auth.failed')]);
    }
    $this->assertGuest();
    $this->assertDatabaseHas('identity_events', ['event' => 'login.limit', 'outcome' => 'denied']);
});

it('rejects expired tampered and cross-identity verification and permits idempotent verification', function () {
    $u = User::factory()->unverified()->create();
    $link = fn ($minutes) => URL::temporarySignedRoute('verification.verify', now()->addMinutes($minutes), ['id' => $u->id, 'hash' => sha1($u->email)]);
    $url = $link(10);
    $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    $this->actingAs($u)->get($url.'x')->assertForbidden();
    $this->get($link(-2))->assertForbidden();
    expect($u->refresh()->hasVerifiedEmail())->toBeFalse();
    $this->get($url)->assertRedirect();
    $this->get($url)->assertRedirect();
    $this->assertDatabaseCount('identity_events', 1);
});

it('binds pending email links and clears sessions, old resets and replay', function () {
    Notification::fake();
    $u = User::factory()->create();
    $old = $u->email;
    $next = 'new@example.test';
    Password::createToken($u);
    $other = syntheticSession($u);
    $this->actingAs($u)->patch('/profile', ['name' => 'Demo', 'email' => $next, 'current_password' => 'password', 'role' => 'super-admin'])->assertSessionHasNoErrors();
    expect($u->refresh()->email)->toBe($old)->and($u->pending_email)->toBe($next)->and($u->role)->toBe(Role::Member);
    $notice = Notification::sent(new AnonymousNotifiable, Notice::class)->first();
    $url = $notice->toMail()->actionUrl;
    $this->get($url.'x')->assertForbidden();
    $this->get($url)->assertOk();
    $this->get($url)->assertOk();
    expect($u->refresh()->email)->toBe($old);
    $this->post($url, ['_token' => csrf_token(), 'password' => 'password'])->assertRedirect('/profile');
    expect($u->refresh()->email)->toBe($next)->and($u->pending_email)->toBeNull()->and($u->hasVerifiedEmail())->toBeTrue();
    $this->assertDatabaseMissing('identity_sessions', ['reference' => $other]);
    $this->assertDatabaseCount('password_reset_tokens', 0);
    $this->get($url)->assertForbidden();
    Notification::assertSentOnDemandTimes(Notice::class, 2);
});

it('protects reset expiry, ownership, suspension and single use without bypassing MFA', function () {
    $u = enrolledIdentity();
    $other = User::factory()->create();
    $ref = syntheticSession($u, true);
    $token = Password::createToken($u);
    $pass = Str::random(60);
    $data = ['email' => $u->email, 'token' => $token, 'password' => $pass, 'password_confirmation' => $pass];
    $this->post('/reset-password', array_replace($data, ['email' => $other->email]))->assertSessionHasErrors('email');
    $this->travel(61)->minutes();
    $this->post('/reset-password', $data)->assertSessionHasErrors('email');
    $data['token'] = Password::createToken($u);
    $u->suspended_at = now();
    $u->save();
    $this->post('/reset-password', $data)->assertSessionHasErrors('email');
    $u->suspended_at = null;
    $u->save();
    $this->post('/reset-password', $data)->assertRedirect('/login');
    $this->assertGuest();
    $this->assertDatabaseMissing('identity_sessions', ['reference' => $ref]);
    expect($u->refresh()->getRawOriginal('remember_token'))->toBeNull();
    $this->post('/reset-password', $data)->assertSessionHasErrors('email');
    $this->post('/login', ['email' => $u->email, 'password' => $pass])->assertRedirect('/challenge');
    $this->assertGuest();
});

it('gates setup, encrypts secrets and rejects OTP replay and recovery reuse', function () {
    $u = User::factory()->create();
    $this->actingAs($u)->get('/security/setup')->assertRedirect('/confirm-password');
    $this->post('/confirm-password', ['password' => 'password']);
    $secret = $this->get('/security/setup')->assertOk()->viewData('secret');
    $otp = (new Google2FA)->getCurrentOtp($secret);
    $login = ['email' => $u->email, 'password' => 'password'];
    $codes = $this->post('/security/mfa/enrol', ['password' => 'password', 'code' => $otp])->assertOk()->viewData('codes');
    expect($codes)->toHaveCount(10)->and($u->refresh()->getRawOriginal('totp_secret'))->not->toBe($secret)
        ->and($u->toJson())->not->toContain($secret, $codes[0], hash('sha256', $codes[0]));
    $this->post('/logout');
    $this->post('/login', $login)->assertRedirect('/challenge');
    $this->get('/profile')->assertRedirect('/login');
    $this->post('/challenge', ['code' => $otp])->assertSessionHasErrors('code')->assertSessionMissing('_old_input.code');
    $this->assertGuest();
    $this->post('/challenge', ['code' => $codes[0]])->assertRedirect();
    $this->assertAuthenticated();
    expect($u->refresh()->recovery)->toHaveCount(9);
    $this->post('/logout');
    $this->post('/login', $login);
    $this->post('/challenge', ['code' => $codes[0]])->assertSessionHasErrors('code');
    $this->assertGuest();
    $this->travel(31)->seconds();
    $this->post('/challenge', ['code' => freshOtp($u)])->assertRedirect();
    $this->assertAuthenticated();
    $this->travel(31)->seconds();
    $new = $this->post('/security/mfa/regenerate', ['password' => 'password', 'code' => freshOtp($u)])->assertOk()->viewData('codes');
    expect(array_intersect($new, $codes))->toBeEmpty();
    $this->travel(31)->seconds();
    $this->post('/security/mfa/disable', ['password' => 'password', 'code' => freshOtp($u)])->assertRedirect('/security');
    expect($u->refresh()->totp_secret)->toBeNull()->and($u->recovery)->toBeNull();
    $audit = DB::table('identity_events')->get()->toJson();
    expect($audit)->toContain('recovery.used', 'mfa.enrol', 'mfa.disable')->not->toContain($secret, $otp, $codes[0], $new[0], session()->getId(), session('identity_ref'), $u->email);
});

it('bounds pending MFA by time and attempts and refuses stale versions', function () {
    $u = enrolledIdentity();
    $login = ['email' => $u->email, 'password' => 'password'];
    $this->post('/login', $login);
    $this->travel(301)->seconds();
    $this->post('/challenge', ['code' => freshOtp($u)])->assertRedirect('/login');
    $this->post('/login', $login);
    Sessions::revoke($u);
    $this->post('/challenge', ['code' => freshOtp($u)])->assertSessionHasErrors('code');
    $this->post('/login', $login);
    for ($i = 0; $i < 5; $i++) {
        $this->post('/challenge', ['code' => 'bad']);
    }
    $this->assertGuest();
    expect(session('challenge'))->toBeNull();
});

it('lists and revokes only owned sessions after confirmation and rejects stale access', function () {
    $u = User::factory()->create();
    $foreign = syntheticSession(User::factory()->create());
    $a = syntheticSession($u);
    $b = syntheticSession($u);
    $this->actingAs($u)->get('/security')->assertSee($a)->assertSee($b)->assertDontSee($foreign);
    $this->delete('/security/sessions/'.$a)->assertRedirect('/confirm-password');
    $this->post('/confirm-password', ['password' => 'password']);
    $this->delete('/security/sessions/'.$foreign)->assertNotFound();
    $this->delete('/security/sessions/'.$a)->assertRedirect('/security');
    $this->assertDatabaseMissing('identity_sessions', ['reference' => $a]);
    $this->delete('/security/sessions/others')->assertRedirect('/security');
    expect(Sessions::active($u)->count())->toBe(1);
    $this->assertDatabaseHas('identity_sessions', ['reference' => $foreign]);
    $this->withSession(['identity_ref' => $b])->get('/security')->assertRedirect('/login');
    $this->assertGuest();
});

it('enforces member and staff idle boundaries and staff assurance', function (Role $role, int $minutes) {
    $u = $role === Role::Member ? User::factory()->create() : enrolledIdentity($role);
    $this->actingAs($u);
    if ($role !== Role::Member) {
        $this->get('/security')->assertRedirect('/login');
        $this->actingAs($u);
        syntheticSession($u, true);
        $this->get('/admin/dashboard')->assertForbidden();
        $this->post('/security/mfa/disable', ['password' => 'password', 'code' => freshOtp($u)])->assertForbidden();
    }
    $this->get('/security')->assertOk();
    $this->travel($minutes)->minutes();
    $this->get('/security')->assertRedirect('/login');
})->with([[Role::Member, 120], [Role::Super, 30]]);

it('guards private bootstrap, assignment, suspension, reactivation and the last administrator', function () {
    $admin = enrolledIdentity();
    $member = enrolledIdentity();
    $ops = new Administration;
    $act = function ($actor, $target, $action, $role = null) use ($ops) {
        $this->travel(35)->seconds();

        return $ops->apply($actor->id, $target->id, $action, 'password', freshOtp($actor), $role);
    };
    expect($act($member, $member, 'assign', Role::Super))->toBeFalse()
        ->and($act($admin, $admin, 'bootstrap'))->toBeTrue()
        ->and($act($member, $member, 'bootstrap'))->toBeFalse()
        ->and($act($admin, $admin, 'suspend'))->toBeFalse();
    $old = syntheticSession($member, true);
    expect($act($admin, $member, 'assign', Role::Security))->toBeTrue();
    $this->assertDatabaseMissing('identity_sessions', ['reference' => $old]);
    $this->travel(301)->seconds();
    $ref = syntheticSession($member->refresh(), true);
    expect($act($admin, $member, 'suspend'))->toBeTrue()->and($member->refresh()->eligible())->toBeFalse()
        ->and($act($admin, $member, 'reactivate'))->toBeTrue()->and($member->refresh()->eligible())->toBeTrue();
    $this->assertDatabaseMissing('identity_sessions', ['reference' => $ref]);
    expect($act($member, $admin, 'suspend'))->toBeFalse()->and($act($member, $member, 'assign', Role::Super))->toBeFalse()
        ->and($admin->refresh()->role)->toBe(Role::Super);
    $this->artisan('identity:manage bootstrap 1 1 --no-interaction')->assertFailed();
});

it('requires explicit deletion confirmation and permits only cancellation while pending', function () {
    $u = User::factory()->create();
    $this->actingAs($u)->post('/profile/deletion', ['password' => 'password'])->assertSessionHasErrorsIn('userDeletion', 'confirmation');
    $data = ['password' => 'password', 'confirmation' => 'yes'];
    $this->post('/profile/deletion', $data)->assertRedirect('/profile');
    $this->post('/profile/deletion', $data)->assertForbidden();
    $this->get('/security')->assertForbidden();
    $this->delete('/profile/deletion', $data)->assertRedirect('/profile');
    expect($u->refresh()->deletion_requested_at)->toBeNull();
    $this->assertDatabaseHas('identity_events', ['event' => 'deletion.cancel']);
});

it('throttles verification resends and denies staff without a second factor', function () {
    $u = User::factory()->unverified()->create();
    $this->actingAs($u);
    for ($i = 0; $i < 6; $i++) {
        $this->post('/email/verification-notification')->assertRedirect();
    }
    $this->post('/email/verification-notification')->assertTooManyRequests();
    $this->post('/logout');
    $staff = User::factory()->create(['role' => Role::Editor]);
    $this->post('/login', ['email' => $staff->email, 'password' => 'password'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('refuses expired OTP, allows a one-period drift and expires recent confirmation', function () {
    $u = enrolledIdentity();
    $this->post('/login', ['email' => $u->email, 'password' => 'password']);
    $this->post('/challenge', ['code' => freshOtp($u, -3)])->assertSessionHasErrors('code');
    $this->post('/challenge', ['code' => freshOtp($u, -1)])->assertRedirect();
    $this->assertAuthenticated();
    $this->post('/confirm-password', ['password' => 'password']);
    $this->travel(11)->minutes();
    $this->delete('/security/sessions/others')->assertRedirect('/confirm-password');
});

it('does not replace an email claimed during the confirmation window', function () {
    Notification::fake();
    $u = User::factory()->create();
    $old = $u->email;
    $next = 'competing@example.test';
    $this->actingAs($u)->patch('/profile', ['name' => 'Test', 'email' => $next, 'current_password' => 'password']);
    $url = Notification::sent(new AnonymousNotifiable, Notice::class)->first()->toMail()->actionUrl;
    User::factory()->create(['email' => strtoupper($next)]);
    $this->post($url, ['_token' => csrf_token(), 'password' => 'password'])->assertConflict();
    expect($u->refresh()->email)->toBe($old);
});

it('keeps the approved fallback after session-format transition', function () {
    $u = User::factory()->create();
    $this->actingAs($u)->withSession(['identity_ref' => null])->get('/profile')->assertRedirect('/login');
    $this->assertGuest();
    expect(config('session.serialization'))->toBe('json')->and(config('session.encrypt'))->toBeTrue();
});
