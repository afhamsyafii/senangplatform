<?php

use App\Identity\Role;
use App\Models\User;
use App\Services\Registry;
use Illuminate\Support\Facades\DB;
use PragmaRX\Google2FA\Google2FA;

function marketStaff(Role $role = Role::Super): User
{
    return User::factory()->create(['role' => $role, 'totp_secret' => (new Google2FA)->generateSecretKey(32)]);
}
function marketCommand(string $action, array $data, ?User $actor = null): ?array
{
    $actor ??= marketStaff();

    return Registry::manage($actor->id, 'password', (new Google2FA)->getCurrentOtp($actor->totp_secret), $action, 1, $data);
}
function marketProposal(): array
{
    return ['website' => 'https://launch.example.test/', 'launch' => 'https://launch.example.test/open', 'access' => 'account', 'provider' => 'Synthetic Provider', 'reason' => 'Fixture', 'evidence' => 'Test review'];
}
function marketActive(): array
{
    config(['platform.synthetic_launch' => true, 'platform.product_links' => ['demo' => [marketProposal()['launch']]]]);
    $ref = marketCommand('propose', marketProposal(), marketStaff(Role::Applications));
    expect(marketCommand('approve', $ref, marketStaff(Role::Security)))->toBe($ref);
    expect(marketCommand('activate', $ref))->toBe($ref);

    return ['version' => $ref['version']];
}
beforeEach(function () {
    DB::table('solutions')->insert(['name' => 'Test Catalogue', 'slug' => 'demo', 'category' => 'Learning', 'solution_url' => 'https://legacy.invalid']);
});

it('rejects ambiguous or credential bearing registry URLs', function ($url) {
    expect(Registry::canonical($url))->toBeFalse();
})->with(['http://app.test', '//app.test', 'https://name@app.test/open', 'https://app.test:443/path', 'https://app.test/%2Fsecret', 'https://app.test/a%', 'https://app.test/../path', "https://app.test/\n", 'https://app.test\\open', 'https://app.test/a//b', 'https://app.test/?token=secret', 'https://app.test/#auth', 'https://app.test/path;code=token', 'https://app.test./']);

it('requires permitted staff, MFA, exact review and a different approver', function () {
    $data = marketProposal();
    expect(marketCommand('propose', $data, marketStaff(Role::Member)))->toBeNull();
    $manager = marketStaff(Role::Applications);
    expect(Registry::manage($manager->id, 'password', 'invalid', 'propose', 1, $data))->toBeNull();
    expect(marketCommand('propose', ['access' => 'SSO'] + $data))->toBeNull();
    expect(marketCommand('propose', ['login' => 'https://example.test/?password=bad'] + $data))->toBeNull();
    $actor = marketStaff();
    $ref = marketCommand('propose', $data, $actor);
    $this->travel(31)->seconds();
    expect(Registry::manage($actor->id, 'password', (new Google2FA)->oathTotp($actor->totp_secret, intdiv(now()->timestamp, 30)), 'approve', 1, $ref))->toBeNull();
    $this->travelBack();
    expect(marketCommand('approve', $ref, marketStaff(Role::Applications)))->toBeNull();
    expect(marketCommand('approve', ['digest' => 'other'] + $ref))->toBeNull();
    expect(marketCommand('activate', $ref))->toBeNull();
    expect(marketCommand('reject', $ref))->toBe($ref);
    expect(marketCommand('approve', $ref))->toBeNull();
    expect(marketCommand('inspect', [])['versions'][0]->status)->toBe('rejected');
    $this->assertDatabaseCount('registry_actions', 2);
    $this->assertDatabaseCount('registry_state', 0);
});

it('keeps the current approval while another proposal is pending and fails closed after tampering', function () {
    $request = marketActive();
    $next = marketCommand('propose', ['launch' => 'https://launch.example.test/new'] + marketProposal());
    $this->actingAs(User::factory()->create())->post('/hub/apps/1/launch', $request)->assertStatus(303)->assertRedirect(marketProposal()['launch']);
    $this->post('/hub/apps/1/launch', ['version' => $next['version']])->assertForbidden();
    expect(marketCommand('approve', $next))->toBe($next);
    expect(marketCommand('activate', $next))->toBeNull();
    DB::table('destination_versions')->where('id', 1)->update(['provider' => 'Altered']);
    $this->post('/hub/apps/1/launch', $request)->assertForbidden();
    $this->assertDatabaseCount('launch_events', 1);
});

it('enforces revocation and lifecycle independently of publication', function ($action) {
    $body = marketActive();
    $version = DB::table('destination_versions')->first();
    expect(marketCommand($action, $body + ['digest' => Registry::digest($version)]))->not->toBeNull();
    $this->actingAs(User::factory()->create())->post('/hub/apps/1/launch', $body)->assertForbidden();
    $this->get('/hub/apps/demo')->assertOk()->assertDontSee('Open application');
    $this->assertDatabaseCount('launch_events', 0);
})->with(['disable', 'maintenance', 'revoke']);

it('keeps metadata filters scoped to reviewed published applications', function () {
    marketActive();
    DB::table('solutions')->insert(['name' => 'Other App', 'slug' => 'other', 'category' => '']);
    $this->actingAs(User::factory()->create());
    $this->get('/hub/apps?provider=value%3ASynthetic%20Provider&access=account')->assertOk()->assertSee('Test Catalogue')->assertDontSee('Other App');
    $this->get('/hub/apps?provider=unknown&access=unknown')->assertSee('Other App')->assertDontSee('Test Catalogue');
    $this->get('/hub/apps?access=sso')->assertStatus(422);
    $this->get('/hub/discover')->assertSee('Uncategorised');
    $this->get('/hub/apps?missing=1')->assertSee('Other App')->assertDontSee('Test Catalogue');
    DB::table('solutions')->where('id', 1)->update(['status' => 'inactive']);
    $this->get('/hub/apps')->assertDontSee('Synthetic Provider');
    $this->post('/hub/apps/1/launch', ['version' => 1])->assertForbidden();
});

it('saves and favourites explicitly, idempotently and only for the current member', function () {
    $owner = User::factory()->create();
    $peer = User::factory()->create();
    $this->actingAs($owner);
    foreach (['favourite', 'favourite', 'saved', 'saved'] as $op) {
        $this->put("/hub/apps/1/$op")->assertRedirect('/hub/apps');
    }
    $this->assertDatabaseCount('user_applications', 1);
    $this->get('/hub/favourites')->assertSee('Test Catalogue');
    $this->actingAs($peer)->get('/hub/my-apps')->assertDontSee('Test Catalogue');
    $this->put('/hub/apps/1/saved', ['user_id' => $owner->id])->assertStatus(422);
    $this->delete('/hub/apps/1/saved');
    $this->actingAs($owner)->delete('/hub/apps/1/favourite');
    $this->get('/hub/favourites')->assertDontSee('Test Catalogue');
    $this->get('/hub/my-apps')->assertSee('Test Catalogue');
    $this->put('/hub/apps/1/favourite');
    DB::table('solutions')->update(['status' => 'inactive']);
    $this->get('/hub/my-apps')->assertSee('Remove saved item')->assertDontSee('Test Catalogue');
    $this->put('/hub/apps/1/saved')->assertNotFound();
    foreach ([1, 2] as $n) {
        $this->delete('/hub/apps/1/saved')->assertRedirect();
    }
    $this->assertDatabaseCount('user_applications', 0);
});

it('rejects destination input, stale requests, GET, disabled activation and excess requests', function () {
    $body = marketActive();
    $this->actingAs(User::factory()->create());
    $this->get('/hub/apps/1/launch')->assertStatus(405);
    foreach (['next', 'redirect', 'destination', 'return_to'] as $key) {
        $this->post('/hub/apps/1/launch', $body + [$key => 'https://other.test/'])->assertStatus(422);
    }
    $this->post('/hub/apps/1/launch?next=bad', $body)->assertStatus(422);
    $this->post('/hub/apps/1/launch', [])->assertStatus(422);
    config(['platform.synthetic_launch' => false]);
    $this->post('/hub/apps/1/launch', $body)->assertForbidden();
    config(['platform.synthetic_launch' => true, 'platform.product_links' => []]);
    foreach (range(1, 5) as $n) {
        $this->post('/hub/apps/1/launch', $body)->assertForbidden();
    }
    $this->post('/hub/apps/1/launch', $body)->assertStatus(429);
    $this->assertDatabaseCount('launch_events', 0);
    $this->assertDatabaseHas('identity_events', ['event' => 'launch.denied']);
});

it('requires active membership for marketplace writes', function (string $state) {
    $member = User::factory()->create(match ($state) {
        'unverified' => ['email_verified_at' => null],
        'suspended' => ['suspended_at' => now()],
        'deletion' => ['deletion_requested_at' => now()],
        'mfa' => ['totp_secret' => (new Google2FA)->generateSecretKey(32)],
        default => []
    });
    if ($state !== 'guest') {
        $this->actingAs($member);
    }
    if ($state === 'revoked') {
        DB::table('identity_sessions')->delete();
    }
    if ($state === 'expired') {
        $this->travel(121)->minutes();
    }
    $status = $state === 'deletion' ? 403 : 302;
    $this->post('/hub/apps/1/launch', ['version' => 1])->assertStatus($status);
    $this->put('/hub/apps/1/favourite')->assertStatus($status);
    $this->delete('/hub/recent', ['confirm' => 'yes'])->assertStatus($status);
    $this->assertDatabaseCount('user_applications', 0);
    $this->assertDatabaseCount('launch_events', 0);
})->with(['guest', 'unverified', 'suspended', 'deletion', 'mfa', 'expired', 'revoked']);

it('requires CSRF protection for all marketplace mutations', function () {
    $this->actingAs(User::factory()->create());
    $this->app['env'] = 'local';
    $this->post('/hub/apps/1/launch', ['version' => 1])->assertStatus(419);
    foreach (['saved', 'favourite'] as $target) {
        $this->put("/hub/apps/1/$target")->assertStatus(419);
        $this->delete("/hub/apps/1/$target")->assertStatus(419);
    }
    $this->delete('/hub/recent', ['confirm' => 'yes'])->assertStatus(419);
});

it('groups the latest visible redirect and clears only personal history', function () {
    $body = marketActive();
    $member = User::factory()->create();
    $this->actingAs(User::factory()->create())->post('/hub/apps/1/launch', $body)->assertStatus(303);
    $this->actingAs($member)->get('/hub/recent')->assertDontSee('Test Catalogue');
    foreach ([1, 2] as $n) {
        $this->travel(1)->minute();
        $this->post('/hub/apps/1/launch', $body)->assertStatus(303)->assertHeader('Referrer-Policy', 'no-referrer')->assertHeader('Cache-Control', 'no-store, private');
    }
    $this->get('/hub/recent')->assertSee(now()->timezone('Asia/Kuala_Lumpur')->format('j M Y, H:i'))->assertSee('Redirect issued')->assertDontSee('Logged in')->assertViewHas('products', fn ($items) => $items->total() === 1);
    DB::table('solutions')->update(['status' => 'inactive']);
    $this->get('/hub/recent')->assertDontSee('Test Catalogue');
    $this->delete('/hub/recent')->assertSessionHasErrors('confirm');
    $this->delete('/hub/recent', ['confirm' => 'yes'])->assertRedirect('/hub/recent');
    $this->assertDatabaseCount('launch_events', 1);
    $this->assertDatabaseMissing('launch_events', ['user_id' => $member->id]);
    $this->assertDatabaseCount('registry_actions', 3);
    expect(DB::table('identity_events')->where('event', 'redirect.issued')->count())->toBe(3);
});

it('rolls back rather than redirect when persistence fails', function ($table) {
    $body = marketActive();
    $this->actingAs(User::factory()->create());
    DB::statement("CREATE TRIGGER reject_write BEFORE INSERT ON $table BEGIN SELECT RAISE(ABORT,'fixture'); END");
    $this->post('/hub/apps/1/launch', $body)->assertServerError()->assertHeaderMissing('Location')->assertDontSee('fixture');
    $this->assertDatabaseCount('launch_events', 0);
})->with(['launch_events', 'identity_events']);

it('publishes independently reviewed metadata without enabling a redirect', function () {
    $ref = marketCommand('propose', marketProposal());
    $this->actingAs(User::factory()->create());
    $this->get('/hub/apps')->assertDontSee('Synthetic Provider');
    expect(marketCommand('approve', $ref))->toBe($ref);
    $this->get('/hub/apps')->assertSee('Synthetic Provider')->assertDontSee('Open application');
    expect(marketCommand('activate', $ref))->toBeNull();
    $this->post('/hub/apps/1/launch', ['version' => $ref['version']])->assertForbidden();
});

it('blocks real origins even with a matching product link and keeps Hub links internal', function () {
    $url = 'https://unapproved.invalid/open';
    config(['platform.synthetic_launch' => true, 'platform.product_links' => ['demo' => [$url]], 'platform.editorial_links' => [$url]]);
    $ref = marketCommand('propose', ['launch' => $url] + marketProposal());
    expect(marketCommand('approve', $ref))->toBe($ref);
    expect(marketCommand('activate', $ref))->toBeNull();
    DB::table('solutions')->update(['solution_content' => '<a href="'.$url.'">Read more</a>']);
    DB::table('pricing_plans')->insert(['solution_id' => 1, 'plan_name' => 'Example', 'cta_url' => $url]);
    $this->actingAs(User::factory()->create())->get('/hub/apps/demo')->assertOk()->assertSee('Example')->assertDontSee($url)->assertDontSee('Open application');
});

it('withdraws untrusted labels, options and launch actions across member views', function () {
    $body = marketActive();
    $this->actingAs(User::factory()->create());
    $this->put('/hub/apps/1/favourite')->assertRedirect();
    $this->post('/hub/apps/1/launch', $body)->assertStatus(303);
    $this->get('/hub/apps/demo')->assertSee('Synthetic Provider')->assertSee('Separate account required')->assertSee('Open application');
    DB::table('destination_versions')->update(['provider' => 'Unreviewed Publisher']);
    foreach (['/hub', '/hub/apps', '/hub/apps/demo', '/hub/my-apps', '/hub/favourites', '/hub/recent'] as $path) {
        $this->get($path)->assertOk()->assertSee('Test Catalogue')->assertDontSee('Synthetic Provider')->assertDontSee('Unreviewed Publisher')->assertDontSee('Open application');
    }
    $this->get('/hub/apps/demo')->assertDontSee('Separate account required');
    $this->post('/hub/apps/1/launch', $body)->assertForbidden()->assertHeaderMissing('Location');
});

it('counts verified provider and access matches before slicing mixed pages', function () {
    marketActive();
    foreach (range(2, 14) as $id) {
        DB::table('solutions')->insert(['name' => "Item $id", 'slug' => "item-$id", 'category' => 'Learning']);
        $ref = marketProposal();
        foreach (['propose', 'approve'] as $action) {
            $staff = marketStaff();
            $ref = Registry::manage($staff->id, 'password', (new Google2FA)->getCurrentOtp($staff->totp_secret), $action, $id, $ref);
            expect($ref)->not->toBeNull();
        }
    }
    DB::table('destination_versions')->where('id', 1)->update(['access' => 'website']);
    $this->actingAs(User::factory()->create());
    $provider = 'provider=value%3ASynthetic%20Provider';
    foreach ([$provider, 'access=account', "$provider&access=account"] as $filter) {
        $this->get("/hub/apps?$filter")->assertOk()->assertDontSee('Test Catalogue')->assertViewHas('products', fn ($p) => $p->total() === 13 && $p->count() === 12);
        $this->get("/hub/apps?$filter&page=2")->assertOk()->assertSee('Item 14')->assertViewHas('products', fn ($p) => $p->total() === 13 && $p->count() === 1);
    }
    $this->get('/hub/apps?access=website')->assertViewHas('products', fn ($p) => $p->total() === 0);
    $this->get('/hub/apps?provider=unknown&access=unknown')->assertSee('Test Catalogue')->assertViewHas('products', fn ($p) => $p->total() === 1);
});

it('requires testing even for a fully activated and sealed synthetic target', function () {
    marketActive();
    $version = Registry::versions()->first();
    app()['env'] = 'local';
    expect(Registry::reviewed($version, 1, 'demo'))->toBeTrue();
    expect(Registry::target($version, 1, 'demo'))->toBeNull();
});

it('retains only typed restricted evidence and never attributes invented references', function () {
    $body = marketActive();
    $member = User::factory()->create();
    $this->actingAs($member)->post('/hub/apps/1/launch', $body)->assertStatus(303);
    $this->post('/hub/apps/1/launch', ['version' => 999])->assertForbidden();
    $this->post('/hub/apps/999/launch', $body)->assertForbidden();
    $this->delete('/hub/recent', ['confirm' => 'yes'])->assertRedirect();
    $this->assertDatabaseCount('launch_events', 0);
    $events = DB::table('identity_events')->whereIn('event', ['redirect.issued', 'launch.denied'])->orderBy('id')->get();
    expect($events)->toHaveCount(3);
    foreach ($events as $i => $event) {
        expect(array_keys((array) $event))->toEqualCanonicalizing(['id', 'actor', 'target', 'event', 'outcome', 'occurred_at', 'solution_id', 'version_id']);
        expect($event->actor)->toBe($member->id)->and($event->target)->toBe($member->id)->and($event->occurred_at)->not->toBeEmpty();
        expect($event->event)->toBe($i ? 'launch.denied' : 'redirect.issued')->and($event->outcome)->toBe($i ? 'denied' : 'success');
        expect($event->solution_id)->toBe($i === 2 ? null : 1)->and($event->version_id)->toBe($i ? null : $body['version']);
    }
    $this->get('/hub/audit')->assertNotFound();
    $this->get('/hub/recent')->assertDontSee('Test Catalogue');
});
