<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

beforeEach(function () {
    Http::preventStrayRequests();
    config(['services.recaptcha.site_key' => 'synthetic', 'services.recaptcha.secret_key' => 'synthetic', 'platform.contact_recipient' => 'box@example.test', 'mail.from.address' => 'site@example.test']);
    $this->fields = ['full_name' => 'Demo', 'email' => 'demo@example.test', 'phone' => '0123456789', 'subject' => 'Pricing', 'message' => 'Question', 'g-recaptcha-response' => 'synthetic-response'];
});

it('disables both registration methods while preserving existing login', function () {
    config(['platform.registration' => false]);
    $this->get('/register')->assertNotFound();
    $this->post('/register', ['role' => 'admin'])->assertNotFound();
    $this->assertDatabaseCount('users', 0);
    $user = User::factory()->unverified()->create();
    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/dashboard');
    $this->get('/profile')->assertOk();
    $this->get('/admin/dashboard')->assertForbidden();
    expect($user->refresh()->email_verified_at)->toBeNull();
});

it('requires reauthentication to change email', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->patch('/profile', ['name' => 'Demo', 'email' => 'change@example.test'])->assertSessionHasErrors('current_password');
    expect($user->refresh()->email)->not->toBe('change@example.test');
});

it('gives the same password recovery response for unknown and known accounts', function () {
    Notification::fake();
    $user = User::factory()->create();
    foreach ([$user->email, 'absent@example.test'] as $email) {
        $this->post('/forgot-password', compact('email'))->assertSessionHasNoErrors()->assertSessionHas('status', 'Request received. Eligible accounts can continue through the test inbox.');
    }
});

it('rejects invalid form fields without flashing the captcha token', function () {
    Mail::fake();
    $this->post('/contact-us', array_replace($this->fields, ['message' => str_repeat('a', 5001), 'email' => ['invalid'], 'subject' => "test\r\nheader"]))->assertSessionHasErrors(['message', 'email', 'subject'])->assertSessionMissing('_old_input.g-recaptcha-response');
    Http::assertNothingSent();
    $this->assertDatabaseCount('contacts', 0);
});

it('fails closed on missing captcha settings', function () {
    config(['services.recaptcha.secret_key' => '']);
    $this->post('/contact-us', $this->fields)->assertSessionHasErrors('captcha');
    Http::assertNothingSent();
});

it('fails closed on bad captcha responses', function (string $case) {
    Mail::fake();
    Http::fake(['*' => match ($case) {
        'timeout' => Http::failedConnection(),
        'status' => Http::response([], 503),
        'malformed' => Http::response('invalid'),
        'type' => Http::response(['success' => 'true', 'hostname' => parse_url(config('app.url'), PHP_URL_HOST)]),
        'host' => Http::response(['success' => true, 'hostname' => 'wrong.test']),
    }]);
    $this->post('/contact-us', $this->fields)->assertSessionHasErrors('captcha')->assertSessionMissing('_old_input.g-recaptcha-response');
    $this->assertDatabaseCount('contacts', 0);
    Mail::assertNothingSent();
})->with(['timeout', 'status', 'malformed', 'type', 'host']);

it('persists one enquiry even when notification fails', function (bool $fails) {
    Http::fake(['*' => Http::response(['success' => true, 'hostname' => parse_url(config('app.url'), PHP_URL_HOST)])]);
    $send = Mail::shouldReceive('send')->once();
    if ($fails) {
        $send->andThrow(new RuntimeException('internal transport details'));
    } else {
        $send->andReturn(new SentMessage(new Symfony\Component\Mailer\SentMessage(
            (new Email)->from('a@example.test')->to('b@example.test')->text('Demo'),
            new Envelope(new Address('a@example.test'), [new Address('b@example.test')])
        )));
    }
    $this->post('/contact-us', $this->fields + ['id' => 999])->assertSessionHas($fails ? 'notice' : 'success')->assertSessionMissing('_old_input.g-recaptcha-response');
    $this->post('/contact-us', $this->fields)->assertSessionHas('notice');
    $this->assertDatabaseCount('contacts', 1)->assertDatabaseMissing('contacts', ['id' => 999]);
})->with([true, false]);

it('keeps the original image until a replacement is persisted', function (bool $fail) {
    $disk = Storage::fake('public');
    $disk->put('profile_images/old.png', 'old');
    $user = User::factory()->create(['file_path' => 'profile_images/old.png']);
    if ($fail) {
        User::updating(fn () => false);
    }
    $file = UploadedFile::fake()->createWithContent('photo.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='));
    $response = $this->actingAs($user)->patch('/profile', ['name' => 'Demo', 'email' => $user->email, 'profile_image' => $file]);
    if ($fail) {
        $response->assertSessionHasErrors('name');
    } else {
        $response->assertSessionHasNoErrors();
    }
    $path = $user->refresh()->file_path;
    expect($disk->allFiles())->toBe([$path]);
    if ($fail) {
        expect($path)->toBe('profile_images/old.png');
    } else {
        expect($path)->toMatch('~^profile_images/[a-zA-Z0-9]{40}\.png$~');
    }
})->with([false, true]);

it('rejects executable uploads', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    $this->actingAs($user)->patch('/profile', ['name' => 'Demo', 'email' => $user->email, 'profile_image' => UploadedFile::fake()->createWithContent('unsafe.php', 'not a raster')])->assertSessionHasErrors('profile_image');
    expect(Storage::disk('public')->allFiles())->toBe([]);
});

it('enforces the production script policy and secure host-only cookies under HTTPS', function () {
    config(['app.url' => 'https://localhost', 'app.debug' => false, 'session.secure' => true]);
    $this->app['env'] = 'production';
    $response = $this->get('https://localhost/')->assertOk();
    expect($response->headers->get('Content-Security-Policy'))->toContain("script-src 'self'")->not->toContain('unsafe-inline', 'unsafe-eval');
    $cookie = collect($response->headers->getCookies())->firstWhere(fn ($item) => $item->getName() === config('session.cookie'));
    expect($cookie->isSecure())->toBeTrue()->and($cookie->isHttpOnly())->toBeTrue()
        ->and($cookie->getDomain())->toBeNull()->and($cookie->getSameSite())->toBe('lax');
});

it('rejects an invalid reset token without revealing the email or flashing the token', function () {
    $user = User::factory()->create();
    foreach ([$user->email, 'absent@example.test'] as $email) {
        $this->post('/reset-password', ['email' => $email, 'password' => 'next-password-secure', 'password_confirmation' => 'next-password-secure', 'token' => 'invalid'])
            ->assertSessionHasErrors(['email' => __('passwords.token')])->assertSessionMissing('_old_input.token');
    }
});

it('does not remove an image still referenced by another profile', function () {
    $disk = Storage::fake('public');
    $path = 'profile_images/shared.png';
    $disk->put($path, 'existing');
    $user = User::factory()->create(['file_path' => $path]);
    User::factory()->create(['file_path' => $path]);
    $this->actingAs($user)->post('/profile/deletion', ['password' => 'password', 'confirmation' => 'yes'])->assertRedirect('/profile');
    $disk->assertExists($path);
});

it('builds the notification with configured addresses using an in-memory mailer', function () {
    Http::fake(['*' => Http::response(['success' => true, 'hostname' => parse_url(config('app.url'), PHP_URL_HOST)])]);
    config(['mail.default' => 'array']);
    $this->post('/contact-us', $this->fields)->assertSessionHas('success');
    $message = Mail::mailer('array')->getSymfonyTransport()->messages()->first()->getOriginalMessage();
    expect($message->getTo()[0]->getAddress())->toBe('box@example.test')
        ->and($message->getFrom()[0]->getAddress())->toBe('site@example.test');
});

it('does not send password reset tokens to the log mailer', function () {
    config(['mail.default' => 'log']);
    Notification::fake();
    $user = User::factory()->create();
    $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');
    Notification::assertNothingSent();
});

it('restores a lengthy enquiry after other validation errors without the CAPTCHA token', function () {
    $message = str_repeat('Hello', 1000);
    $this->from('/contact-us')->post('/contact-us', array_replace($this->fields, ['message' => $message, 'email' => 'invalid']))
        ->assertSessionHasErrors('email')->assertSessionMissing('_old_input.g-recaptcha-response');
    $this->get('/contact-us')->assertOk()->assertSee('maxlength="5000"', false)
        ->assertSee('>'.$message.'</textarea>', false)->assertSee('value="Pricing"', false)->assertDontSee('synthetic-response');
    Http::assertNothingSent();
});

it('restores an escaped enquiry after a CAPTCHA failure', function () {
    Http::fake(['https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => false])]);
    $message = '</textarea><script>alert("synthetic")</script>';
    $this->post('/contact-us', array_replace($this->fields, ['message' => $message]))
        ->assertSessionHasErrors('captcha')->assertSessionMissing('_old_input.g-recaptcha-response');
    $this->get('/contact-us')->assertOk()->assertSee('>'.e($message).'</textarea>', false)
        ->assertDontSee($message, false)->assertDontSee('synthetic-response');
    $this->assertDatabaseCount('contacts', 0);
});

it('does not echo array-valued messages following validation', function () {
    $this->from('/contact-us')->post('/contact-us', array_replace($this->fields, ['message' => ['array-marker']]))
        ->assertSessionHasErrors('message')->assertSessionMissing('_old_input.g-recaptcha-response');
    $this->get('/contact-us')->assertOk()->assertSee('aria-describedby="message-error"></textarea>', false)
        ->assertDontSee('array-marker')->assertDontSee('synthetic-response');
    Http::assertNothingSent();
});
