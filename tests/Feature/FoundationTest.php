<?php

use App\Models\Solutions;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

it('boots a catalogue without seed data and keeps the published site', function () {
    expect(config('platform.display_timezone'))->toBe('Asia/Kuala_Lumpur');
    $this->get('/')->assertOk()->assertSee('Application catalogue');
    $this->get('/contact-us')->assertOk();
    Solutions::create(['slug' => 'sample', 'category' => 'Demo', 'name' => 'Sample', 'status' => 'inactive']);
    $this->get('/sample/videos')->assertNotFound();
    Solutions::query()->update(['status' => 'active']);
    $this->get('/')->assertOk()->assertSee('Sample');
    $this->assertDatabaseCount('visits', 0);
});

it('protects successful and error responses', function (string $path, int $status) {
    config(['app.debug' => false]);
    $this->get($path)->assertStatus($status)
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'no-referrer')
        ->assertHeader('Permissions-Policy')
        ->assertHeader('Content-Security-Policy')
        ->assertDontSee(base_path())->assertDontSee('APP_KEY');
})->with([['/', 200], ['/up', 200], ['/.env', 404], ['/missing', 404], ['/hub', 302]]);

it('keeps admin operations closed even to signed in users', function () {
    $this->get('/admin/dashboard')->assertRedirect('/login');
    $this->actingAs(User::factory()->create());
    $this->get('/admin/dashboard')->assertForbidden();
    $this->post('/admin/users', ['role' => 'admin'])->assertForbidden();
    foreach (Route::getRoutes() as $route) {
        if (str_starts_with($route->uri(), 'admin/')) {
            expect($route->middleware())->toContain('auth', 'can:access-admin');
        }
    }
});

it('never launches through a user supplied destination', function () {
    $this->actingAs(User::factory()->create())->post('/hub/apps/1/launch', ['url' => 'https://example.invalid'])
        ->assertStatus(422)->assertHeaderMissing('Location')->assertDontSee('example.invalid');
    $this->assertDatabaseCount('launch_events', 0);
});

it('rejects unexpected hosts', function () {
    $this->get('https://example.invalid/')->assertBadRequest();
});

it('fails closed outside development without TLS or a key', function () {
    config(['app.url' => 'https://localhost', 'session.secure' => true, 'app.debug' => false]);
    $this->app['env'] = 'production';
    $this->withHeader('X-Forwarded-Proto', 'https')->get('http://localhost/up')->assertServiceUnavailable();
    $this->get('https://localhost/up')->assertOk();
    config(['app.key' => null]);
    $this->get('https://localhost/up')->assertServiceUnavailable();
});

it('does not leak exception details', function () {
    config(['app.debug' => false]);
    Route::get('/test-error', fn () => throw new RuntimeException('sensitive-marker'));
    $this->get('/test-error')->assertServerError()->assertDontSee('sensitive-marker')->assertDontSee(base_path());
});

it('includes csrf protection on public submissions', function () {
    $this->app['env'] = 'local';
    $this->post('/contact-us')->assertStatus(419);
});

it('keeps seed data empty and enforces unique email on isolated sqlite', function () {
    expect(DB::connection()->getDatabaseName())->toBe(':memory:');
    $this->seed()->assertDatabaseCount('users', 0);
    $user = User::factory()->create();
    expect(fn () => User::factory()->create(['email' => $user->email]))
        ->toThrow(UniqueConstraintViolationException::class);
});

it('rejects tokenless submissions from other origins with security headers', function (string $site) {
    $this->app['env'] = 'local';
    $response = $this->post('/contact-us', [], ['Sec-Fetch-Site' => $site]);
    $response->assertStatus(419)
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('Referrer-Policy', 'no-referrer');
    expect($response->headers->get('Content-Security-Policy'))->toContain("frame-ancestors 'none'");
})->with(['same-site', 'cross-site']);
