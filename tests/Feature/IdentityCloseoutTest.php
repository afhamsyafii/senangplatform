<?php

use App\Identity\Attempts;
use App\Identity\Audit;
use App\Identity\Factors;
use App\Identity\Notice;
use App\Identity\Role;
use App\Identity\Sessions;
use App\Models\User;
use Illuminate\Notifications\Events\NotificationSending;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

function pendingProof(User $user, string $next = 'pending@example.test', int $minutes = 60): string
{
    $token = Str::random(64);
    $user->pending_email = $next;
    $user->pending_digest = hash('sha256', $next.'|'.$token);
    $user->saveOrFail();

    return URL::temporarySignedRoute('email.replace', now()->addMinutes($minutes), ['id' => $user->id, 'token' => $token]);
}

it('returns the same guest acknowledgement and cookies for new, duplicate and suspended staff registration', function () {
    config(['platform.registration' => true, 'platform.registration_ready' => true, 'platform.terms_version' => 'fixture']);
    Notification::fake();
    $password = Str::random(32);
    $input = ['email' => 'test@example.test', 'name' => 'Test', 'password' => $password, 'password_confirmation' => $password, 'terms' => 'yes', 'version' => 'fixture'];
    $shape = function ($data) {
        $result = $this->post('/register', $data)->assertRedirect('/login')->assertSessionHasNoErrors();
        $this->assertGuest();
        expect(session('identity_ref'))->toBeNull();

        return [$result->getStatusCode(), $result->getContent(), session('status'), array_map(fn ($cookie) => [$cookie->getName(), $cookie->isHttpOnly(), $cookie->isSecure()], $result->headers->getCookies())];
    };
    $first = $shape($input);
    $user = User::query()->sole();
    $before = $user->getRawOriginal();
    $input['name'] = 'Impostor';
    $input['email'] = strtoupper($input['email']);
    $input['password'] = $input['password_confirmation'] = Str::random(32);
    expect($shape($input))->toBe($first)->and($user->refresh()->getRawOriginal())->toBe($before);
    $user->role = Role::Security;
    $user->suspended_at = now();
    $user->save();
    expect($shape($input))->toBe($first)->and($user->refresh()->role)->toBe(Role::Security);
    Notification::assertCount(1);
    $this->assertDatabaseCount('identity_sessions', 0);
});

it('binds replacement to the current proof, owner and password under lock', function () {
    $user = User::factory()->create();
    $original = $user->email;
    $expired = pendingProof($user, minutes: -1);
    $this->actingAs($user)->get($expired)->assertForbidden();
    $this->post($expired, ['_token' => csrf_token(), 'password' => 'password'])->assertForbidden();
    $old = pendingProof($user);
    $url = pendingProof($user, 'newer@example.test');
    $this->get($old)->assertForbidden();
    $this->post($old, ['_token' => csrf_token(), 'password' => 'password'])->assertForbidden();
    $this->get($url)->assertOk()->assertSee('Confirm email change')->assertHeader('Referrer-Policy', 'no-referrer');
    $this->post($url, ['_token' => csrf_token()])->assertSessionHasErrors('password');
    $this->post($url, ['_token' => csrf_token(), 'password' => 'incorrect'])->assertForbidden();
    $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    $this->post($url, ['_token' => csrf_token(), 'password' => 'password'])->assertForbidden();
    $this->actingAs($user);
    Sessions::revoke($user);
    $this->post($url, ['_token' => csrf_token(), 'password' => 'password'])->assertRedirect('/login');
    expect($user->refresh()->email)->toBe($original);
});

it('requires an assured grant on both email confirmation methods', function () {
    $user = enrolledIdentity();
    $url = pendingProof($user);
    $this->actingAs($user)->get($url)->assertRedirect('/login');
    $this->actingAs($user)->post($url, ['_token' => csrf_token(), 'password' => 'password'])->assertRedirect('/login');
    expect($user->refresh()->pending_digest)->not->toBeNull();
});

it('enforces CSRF on replacement and private security headers on errors', function () {
    config(['app.debug' => false]);
    $user = User::factory()->create();
    $url = pendingProof($user);
    $this->actingAs($user);
    $this->app['env'] = 'local';
    $error = $this->post($url, ['password' => 'password'])->assertStatus(419);
    $this->post($url, ['password' => 'password'], ['Sec-Fetch-Site' => 'same-origin'])->assertStatus(419);
    $this->app['env'] = 'testing';
    Route::get('/security/test-failure', fn () => throw new RuntimeException('secret-marker'));
    Log::spy();
    $failure = $this->get('/security/test-failure')->assertServerError()->assertDontSee('secret-marker');
    Log::shouldHaveReceived('error')->once()->with('Identity request failed', ['type' => RuntimeException::class]);
    foreach ([$error, $failure, $this->get($url.'x')->assertForbidden(), $this->post($url, ['_token' => csrf_token()])->assertRedirect()] as $response) {
        $response->assertHeader('Referrer-Policy', 'no-referrer')->assertHeader('X-Frame-Options', 'DENY');
        expect($response->headers->get('Cache-Control'))->toContain('private', 'no-store')
            ->and($response->headers->get('Content-Security-Policy'))->toContain("script-src 'self'");
    }
    expect($user->refresh()->pending_digest)->not->toBeNull();
});

it('does not present a stale user on public routes or prune active, foreign or retained records', function () {
    $user = User::factory()->create();
    $foreign = syntheticSession(User::factory()->create());
    $expired = syntheticSession($user);
    DB::table('identity_sessions')->whereIn('reference', [$expired, $foreign])->update(['seen' => now()->subHours(3)->timestamp]);
    $this->actingAs($user)->get('/')->assertSee('href="'.route('profile.edit').'"', false);
    $current = session('identity_ref');
    Audit::record('login', $user);
    $this->artisan('identity:expired '.$user->id)->assertSuccessful();
    $this->assertDatabaseHas('identity_sessions', ['reference' => $expired]);
    $this->artisan('identity:expired '.$user->id.' --apply')->assertSuccessful();
    $this->assertDatabaseMissing('identity_sessions', ['reference' => $expired]);
    $this->assertDatabaseHas('identity_sessions', ['reference' => $current]);
    $this->assertDatabaseHas('identity_sessions', ['reference' => $foreign]);
    $this->assertDatabaseHas('identity_events', ['event' => 'login']);
    $this->get('/security')->assertOk();
    DB::table('identity_sessions')->where('reference', $current)->delete();
    $this->get('/')->assertDontSee('href="'.route('profile.edit').'"', false);
    $this->get('/security')->assertRedirect('/login');
});

it('uses fixed windows independent of cache and does not extend denial', function () {
    config(['cache.default' => 'missing']);
    for ($i = 0; $i < 5; $i++) {
        expect(Attempts::reserve('operator:123', 5, 300))->toBeTrue();
    }
    expect(Attempts::reserve('operator:123', 5, 300))->toBeFalse()->and(Attempts::reserve('operator:456', 5, 300))->toBeTrue();
    $this->travel(299)->seconds();
    expect(Attempts::reserve('operator:123', 5, 300))->toBeFalse();
    $this->travel(1)->second();
    expect(Attempts::reserve('operator:123', 5, 300))->toBeTrue();
});

it('fails closed without the shared reservation table', function () {
    config(['app.debug' => false]);
    DB::statement('ALTER TABLE identity_attempts RENAME TO unavailable_attempts');
    $this->post('/login', ['email' => 'unknown@example.test', 'password' => 'sensitive'])->assertStatus(503)->assertDontSee('sensitive');
    $this->assertGuest();
});

it('reports unavailable mail uniformly and blocks new pending addresses', function () {
    Notification::fake();
    $user = User::factory()->unverified()->create();
    config(['mail.mailers.array.transport' => 'smtp', 'platform.registration' => true, 'platform.registration_ready' => true, 'platform.terms_version' => 'fixture']);
    $this->get('/register')->assertNotFound();
    $this->get('/forgot-password')->assertSee('currently unavailable');
    foreach ([$user->email, 'absent@example.test'] as $email) {
        $this->post('/forgot-password', compact('email'))->assertSessionHas('status', 'Password recovery is currently unavailable.');
    }
    $this->actingAs($user)->get('/verify-email')->assertSee('currently unavailable');
    $this->post('/email/verification-notification')->assertSessionHas('status', 'Email verification is currently unavailable.');
    $this->patch('/profile', ['name' => 'Member', 'email' => 'pending@example.test', 'current_password' => 'password'])->assertSessionHasErrors('email');
    expect($user->refresh()->pending_email)->toBeNull();
    config(['mail.default' => null]);
    expect(Notice::available())->toBeFalse();
    Notification::assertNothingSent();
});

it('redacts transport failures and correlates known denials without logging credentials', function () {
    $user = User::factory()->create();
    $secret = Str::random(60);
    Log::spy();
    Event::listen(NotificationSending::class, fn () => throw new RuntimeException($secret));
    Notice::deliver($user, 'Security update');
    Log::shouldHaveReceived('warning')->once()->with('Identity notification unavailable');
    foreach ([$user->email, strtoupper($user->email)] as $email) {
        $this->post('/login', ['email' => $email, 'password' => $secret, 'code' => $secret, 'token' => $secret])->assertSessionMissing('_old_input.password')->assertSessionMissing('_old_input.code')->assertSessionMissing('_old_input.token');
    }
    $events = DB::table('identity_events')->where('event', 'login')->where('outcome', 'denied')->where('target', $user->id)->get();
    expect($events)->toHaveCount(2)->and($events->toJson())->not->toContain($secret, session()->getId(), $user->email);
    Log::shouldNotHaveReceived('error');
    Log::shouldNotHaveReceived('info');
});

it('explains recovery restrictions and refuses recovery codes for factor changes', function () {
    $user = enrolledIdentity();
    $codes = Factors::issue($user);
    $user->save();
    $this->post('/login', ['email' => $user->email, 'password' => 'password']);
    $this->post('/challenge', ['code' => $codes[0]]);
    $this->get('/security')->assertSee('private review');
    $this->post('/security/mfa/disable', ['password' => 'password', 'code' => $codes[1]])->assertSessionHasErrors('code');
    expect($user->refresh()->totp_secret)->not->toBeNull()->and($user->recovery)->toHaveCount(9);
});
