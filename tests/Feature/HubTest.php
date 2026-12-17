<?php

use App\Identity\Role;
use App\Models\User;
use App\Services\MemberPreferences;
use Illuminate\Support\Facades\DB;
use PragmaRX\Google2FA\Google2FA;

it('protects every workspace entry point from guests and unverified users', function () {
    $paths = ['/hub', '/hub/recommendations', '/hub/apps', '/hub/apps/demo', '/hub/settings', '/hub/settings/preferences', '/hub/discover', '/hub/onboarding'];
    foreach ($paths as $path) {
        $this->get($path)->assertRedirect('/login');
    }
    $this->post('/hub/onboarding')->assertRedirect('/login');
    $this->post('/hub/onboarding/skip')->assertRedirect('/login');
    $this->patch('/hub/settings/preferences')->assertRedirect('/login');
    $this->actingAs(User::factory()->unverified()->create());
    foreach ($paths as $path) {
        $this->get($path)->assertRedirect('/verify-email');
    }
    $this->post('/hub/onboarding')->assertRedirect('/verify-email');
    $this->get('/dashboard')->assertRedirect('/profile');
    $this->get('/profile')->assertOk();
    $this->get('/')->assertSee(route('profile.edit'))->assertDontSee(route('hub.overview').'"', false);
    $this->assertDatabaseCount('member_preferences', 0);
});

it('denies incomplete MFA even after a correct password', function (Role $role) {
    $user = User::factory()->create(['role' => $role, 'totp_secret' => (new Google2FA)->generateSecretKey(32)]);
    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/challenge');
    $this->get('/hub')->assertRedirect('/login');
    $this->actingAs($user)->get('/hub')->assertRedirect('/login');
})->with([Role::Member, Role::Editor]);

it('enforces identity restrictions on reads and writes', function (string $state) {
    $user = User::factory()->create(match ($state) {
        'deletion' => ['deletion_requested_at' => now()],
        'suspended' => ['suspended_at' => now()],
        'staff' => ['role' => Role::Editor],
        default => [],
    });
    $this->actingAs($user);
    if ($state === 'expired') {
        $this->travel(121)->minutes();
    }
    if ($state === 'revoked') {
        DB::table('identity_sessions')->delete();
    }
    $this->get('/')->assertDontSee(route('hub.overview').'"', false);
    $expected = $state === 'deletion' ? 403 : 302;
    $this->get('/hub')->assertStatus($expected)->assertDontSee('Welcome back');
    $this->patch('/hub/settings/preferences', ['purpose' => 'business'])->assertStatus($expected);
    $this->assertDatabaseCount('member_preferences', 0);
})->with(['deletion', 'suspended', 'staff', 'expired', 'revoked']);

it('uses canonical protected login destinations only', function (string $path, string $destination) {
    DB::table('solutions')->insert(['name' => 'Demo', 'slug' => 'demo', 'category' => 'Tools']);
    $user = User::factory()->create();
    if ($path === '/hub/apps/%2F') {
        $this->get($path)->assertNotFound();
        $this->withSession(['url.intended' => url($path)]);
    } elseif (str_starts_with($path, '/hub')) {
        $this->get($path)->assertRedirect('/login');
    } elseif ($path !== '') {
        $this->withSession(['url.intended' => $path]);
    }
    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect($destination);
    $this->get('/dashboard')->assertRedirect('/hub');
    $this->get('/hub')->assertOk()->assertSee($user->name);
})->with([
    ['', '/dashboard'], ['/hub/recommendations', '/hub/recommendations'], ['/hub/apps/demo', '/hub/apps/demo'], ['/hub/apps/absent', '/dashboard'],
    ['/hub/settings/preferences', '/hub/settings/preferences'], ['//other.invalid/hub', '/dashboard'],
    ['https://other.invalid/hub', '/dashboard'], ['/hub/apps/demo?next=bad', '/dashboard'], ['/hub/apps/%2F', '/dashboard'],
]);

it('isolates private member content and leaves later modules unavailable', function () {
    $this->get('/register')->assertNotFound();
    $this->actingAs(User::factory()->create(['name' => '<b>Aina</b>']));
    $this->get('/hub')->assertOk()->assertSee('<b>Aina</b>')->assertDontSee('<b>Aina</b>', false)
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertHeader('Referrer-Policy', 'no-referrer')
        ->assertHeader('Content-Security-Policy')->assertHeader('Cache-Control', 'no-store, private')
        ->assertSee('No published applications')->assertSee('Manage recommendations');
    $this->get('/hub/settings')->assertSee(route('security'))->assertSee(route('profile.edit'));
    $this->get('/admin/dashboard')->assertForbidden();
    foreach (['/hub/saved', '/hub/apps/demo/launch', '/hub/sso', '/hub/history'] as $path) {
        $this->get($path)->assertNotFound();
    }
    $this->get('/sitemap.xml')->assertDontSee('/hub');
});

it('requires CSRF proof for preference changes', function () {
    $this->actingAs(User::factory()->create());
    $this->app['env'] = 'local';
    $this->post('/hub/onboarding')->assertStatus(419);
    $this->post('/hub/onboarding/skip')->assertStatus(419);
    $this->patch('/hub/settings/preferences')->assertStatus(419);
    $this->assertDatabaseCount('member_preferences', 0);
});

it('allows skip, resume, edit and removal without reverting completion', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->get('/hub/apps')->assertOk()->assertSee('No published applications');
    $this->assertDatabaseCount('member_preferences', 0);
    $this->post('/hub/onboarding/skip')->assertRedirect('/hub');
    $this->get('/hub')->assertSee('Resume setup');
    $this->post('/hub/onboarding', ['purpose' => 'learning', 'industry' => 'education', 'organisation_size' => 'solo', 'interests' => ['training', 'training']])->assertRedirect('/hub');
    $first = MemberPreferences::read($user);
    expect($first['interests'])->toBe(['training'])->and($first['completed_at'])->not->toBeNull();
    $this->travel(1)->minute();
    $this->post('/hub/onboarding/skip');
    $this->get('/hub')->assertDontSee('Resume setup')->assertDontSee('Set preferences');
    $this->patch('/hub/settings/preferences', ['purpose' => 'business'])->assertRedirect('/hub/settings/preferences');
    expect(MemberPreferences::read($user)['purpose'])->toBe('business');
    $this->patch('/hub/settings/preferences')->assertSessionHasNoErrors();
    expect(MemberPreferences::read($user))->toMatchArray(['purpose' => null, 'industry' => null, 'organisation_size' => null, 'interests' => [], 'completed_at' => $first['completed_at'], 'skipped_at' => null]);
    $this->assertDatabaseCount('member_preferences', 1);
});

it('rejects malformed values, identity changes and foreign preference targets', function () {
    $owner = User::factory()->create();
    $peer = User::factory()->create();
    $this->actingAs($owner)->post('/hub/onboarding', ['industry' => 'education'])->assertSessionHasNoErrors();
    $this->actingAs($peer)->get('/hub/settings/preferences?user_id='.$owner->id)->assertDontSee('value="education" selected', false);
    $this->patch('/hub/settings/preferences/'.$owner->id)->assertNotFound();
    foreach (['purpose' => 'other', 'industry' => ['education'], 'organisation_size' => 'huge', 'interests' => ['unknown'], 'user_id' => $owner->id, 'role' => 'super', 'completed_at' => 'now'] as $key => $value) {
        $this->patch('/hub/settings/preferences', [$key => $value])->assertSessionHasErrors($key === 'interests' ? 'interests.0' : $key);
    }
    $this->post('/hub/onboarding')->assertSessionHasNoErrors();
    expect($peer->refresh()->role)->toBe(Role::Member)->and(MemberPreferences::read($owner)['industry'])->toBe('education');
});

it('reuses published catalogue data with literal filters and safe internal detail', function () {
    $rows = require base_path('tests/Database/fixtures.php');
    foreach (['solutions', 'solution_features', 'pricing_plans', 'video_categories', 'solution_videos'] as $table) {
        DB::table($table)->insert($rows[$table]);
    }
    DB::table('solutions')->update(['solution_content' => '<p>100%_details</p><script>unsafe()</script>']);
    DB::table('solutions')->insert(['name' => 'Unlisted', 'category' => 'Hidden', 'slug' => 'hidden', 'status' => 'inactive']);
    foreach (range(10, 22) as $id) {
        DB::table('solutions')->insert(['name' => 'App '.$id, 'category' => 'Tools', 'slug' => 'app'.$id]);
    }
    $this->actingAs(User::factory()->create());
    $this->get('/hub')->assertSee('Demo Suite')->assertDontSee('Unlisted')->assertDontSee('App 12');
    $this->get('/hub/discover')->assertSee('Education')->assertDontSee('Hidden');
    $this->get('/hub/apps?q=100%25_details')->assertSee('Demo Suite')->assertDontSee('App 10');
    $this->get('/hub/apps?q=demo&category=Tools')->assertSee('No matching applications');
    $this->get('/hub/apps?sort=az')->assertSeeInOrder(['App 10', 'App 11'])->assertDontSee('Unlisted')->assertDontSee('Demo Suite');
    $this->get('/hub/apps?sort=az&page=2')->assertSeeInOrder(['App 22', 'Demo Suite']);
    $this->get('/hub/apps?sort=za')->assertSeeInOrder(['Demo Suite', 'App 22']);
    $this->get('/hub/apps?q[]=bad')->assertStatus(422);
    $this->get('/hub/apps/hidden')->assertNotFound();
    $this->get('/hub/apps/demo')->assertOk()->assertSee('Reporting')->assertSee('Lesson one')->assertSee('Standard')->assertSee('Website pending verification')->assertDontSee('unapproved.invalid')->assertDontSee('<script>unsafe()', false);
});

it('shares a bounded write budget across setup and edits without blocking discovery', function () {
    $this->actingAs(User::factory()->create());
    foreach (range(1, 12) as $attempt) {
        $this->post('/hub/onboarding/skip')->assertRedirect('/hub');
    }
    $this->patch('/hub/settings/preferences', ['industry' => 'retail'])->assertStatus(429);
    $this->get('/hub/apps')->assertOk();
    $this->travel(61)->seconds();
    $this->post('/hub/onboarding')->assertRedirect('/hub');
});
