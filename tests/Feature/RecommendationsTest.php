<?php

use App\Identity\Role;
use App\Models\User;
use App\Services\RecommendationGovernance;
use App\Services\Recommendations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use PragmaRX\Google2FA\Google2FA;

function recOperation(string $operation, array $input, Role $role = Role::Applications): ?array
{
    $otp = new Google2FA;
    $actor = User::factory()->create(['role' => $role, 'totp_secret' => $otp->generateSecretKey(32)]);

    return RecommendationGovernance::manage($actor->id, 'password', $otp->getCurrentOtp($actor->totp_secret), $operation, $input);
}
function recMap(int $id = 1): array
{
    return ['solution' => $id, 'revision' => 0, 'order' => 2, 'featured' => true, 'interests' => ['finance', 'training'], 'industries' => ['education']];
}
beforeEach(function () {
    DB::table('solutions')->insert(['name' => 'Fixture Books', 'slug' => 'books', 'category' => 'Learning']);
});
it('scores one condition at a time without inferring extra preferences', function ($interests, $industry, $featured, $score) {
    $app = (object) ['interests' => '["finance","training"]', 'industries' => '["education"]', 'featured' => $featured];
    $result = Recommendations::score(compact('interests', 'industry') + ['purpose' => 'business', 'organisation_size' => 'solo'], DB::table('recommendation_rules')->sole(), $app);
    expect($result['score'] ?? 0)->toBe($score);
    expect(count($result['reasons'] ?? []))->toBe((int) (bool) $interests + (int) (bool) $industry + (int) $featured);
})->with([[[], null, false, 0], [[], null, true, 1], [[], 'education', false, 3], [['finance'], null, false, 5], [['finance', 'training'], null, false, 5], [['training', 'finance'], 'education', true, 9]]);

it('requires private MFA authority and separates proposal from activation', function () {
    $proposal = RecommendationGovernance::WEIGHTS + ['reason' => 'Fixture review'];
    $actor = User::factory()->create(['role' => Role::Super, 'totp_secret' => (new Google2FA)->generateSecretKey(32)]);
    expect(RecommendationGovernance::manage($actor->id, 'password', 'invalid', 'inspect', []))->toBeNull();
    expect(recOperation('map', recMap(), Role::Member))->toBeNull();
    expect(recOperation('map', ['interests' => ['retired']] + recMap()))->toBeNull();
    expect(recOperation('map', ['industries' => ['other', 'other']] + recMap()))->toBeNull();
    expect(recOperation('propose', ['interest' => 10] + $proposal))->toBeNull();
    expect(recOperation('propose', $proposal, Role::Support))->toBeNull();
    $pending = recOperation('propose', $proposal);
    expect($pending)->toBe(['version' => 2]);
    $activate = $pending + ['current' => 1];
    expect(recOperation('activate', $activate))->toBeNull();
    expect(recOperation('activate', ['current' => 5] + $pending, Role::Security))->toBeNull();
    expect(recOperation('inspect', [], Role::Security)['active'])->toBe(1);
    expect(recOperation('activate', $activate, Role::Security))->toBe(['active' => 2]);
    expect(recOperation('activate', ['current' => 2] + $pending, Role::Security))->toBeNull();
    $this->assertDatabaseCount('recommendation_rules', 2);
    $this->assertDatabaseHas('identity_events', ['event' => 'recommendation.activate', 'outcome' => 'success']);
    $this->assertDatabaseHas('identity_events', ['event' => 'recommendation.denied', 'outcome' => 'denied']);
    $this->assertDatabaseCount('registry_actions', 0);
    app()['env'] = 'local';
    expect(recOperation('map', recMap()))->toBeNull();
});

it('rejects stale revisions, hidden applications, broken rules and retired tags', function () {
    $user = User::factory()->create();
    $get = fn () => Recommendations::forMember($user)['items']->count();
    expect($get())->toBe(0);
    $version = recOperation('map', recMap());
    expect($get())->toBe(1);
    expect(recOperation('map', recMap()))->toBeNull();
    DB::table('recommendation_state')->delete();
    expect($get())->toBe(0);
    DB::table('recommendation_state')->insert(['scope' => 'hub', 'rule_id' => 1]);
    foreach ([['status' => 'inactive'], ['slug' => 'admin'], ['slug' => 'not/routable'], ['slug' => 'different']] as $change) {
        DB::table('solutions')->update($change);
        expect($get())->toBe(0);
        DB::table('solutions')->update(['status' => 'active', 'slug' => 'books']);
    }
    DB::table('recommendation_rules')->update(['interest' => 99]);
    expect($get())->toBe(0);
    DB::table('recommendation_rules')->update(['interest' => 5]);
    DB::table('recommendation_mappings')->update(['interests' => '["unknown"]']);
    expect($get())->toBe(0);
    $revision = recOperation('map', $version + recMap());
    expect($get())->toBe(1);
    expect(recOperation('retire', $revision + ['solution' => 1]))->not->toBeNull();
    expect($get())->toBe(0);
    $this->assertDatabaseCount('recommendation_mappings', 3);
    $this->assertDatabaseCount('solutions', 1);
});

it('uses explicit preferences, honest fallback and opt-out without external calls', function () {
    Http::preventStrayRequests();
    Http::fake();
    recOperation('map', recMap());
    $user = User::factory()->create();
    $this->actingAs($user)->get('/hub')->assertSee('Featured applications')->assertDontSee('No published applications');
    $this->post('/hub/onboarding/skip');
    $path = '/hub/recommendations';
    $this->get($path)->assertOk()->assertSee('Featured applications')->assertDontSee('Matches your')->assertDontSee('Open application')->assertSee('Website pending verification')->assertHeader('Cache-Control', 'no-store, private');
    $prefs = ['industry' => 'education', 'interests' => ['finance', 'training']];
    $this->patch('/hub/settings/preferences', $prefs);
    $this->get($path)->assertSee('Matches your interest in Accounting and finance.')->assertSee('Matches your industry selection of Education.')->assertDontSee('9%');
    $this->put('/hub/settings/recommendations', ['enabled' => '0'])->assertRedirect($path);
    $this->patch('/hub/settings/preferences', $prefs);
    $this->get($path)->assertSee('Personalisation is off')->assertDontSee('Matches your');
    $this->get('/hub/apps')->assertSee('Fixture Books');
    $this->put('/hub/settings/recommendations', ['enabled' => '1']);
    $this->get($path)->assertSee('Recommended for you');
    $this->patch('/hub/settings/preferences', []);
    $this->get($path)->assertSee('Featured applications')->assertDontSee('Matches your');
    Http::assertNothingSent();
    $this->assertDatabaseCount('launch_events', 0);
});

it('restores only own dismissals and hides details after unpublication', function () {
    recOperation('map', recMap());
    $owner = User::factory()->create();
    $peer = User::factory()->create();
    $path = '/hub/recommendations';
    $dismiss = "$path/1/dismissed";
    $this->actingAs($owner);
    foreach ([1, 2] as $ignored) {
        $this->put($dismiss)->assertRedirect($path);
    }
    $this->assertDatabaseCount('recommendation_dismissals', 1);
    $this->patch('/hub/settings/preferences', ['industry' => 'education']);
    $this->get($path)->assertSee('No suggestions right now')->assertSee('Dismissed applications');
    $this->actingAs($peer)->get($path)->assertSee('Featured applications')->assertDontSee('Dismissed applications');
    $this->delete($dismiss, ['user_id' => $owner->id])->assertStatus(422);
    $this->delete($dismiss);
    $this->delete("$path/dismissed");
    $this->assertDatabaseCount('recommendation_dismissals', 1);
    $this->actingAs($owner)->delete($dismiss);
    $this->get($path)->assertSee('Recommended for you');
    $this->put($dismiss);
    DB::table('solutions')->update(['status' => 'inactive']);
    $this->get($path)->assertSee('Unavailable application')->assertDontSee('Fixture Books');
    $this->delete("$path/dismissed");
    $this->assertDatabaseCount('recommendation_dismissals', 0);
    $this->put($dismiss)->assertNotFound();
});

it('excludes saves and favourites and restricts return targets and input', function () {
    recOperation('map', recMap());
    $this->actingAs(User::factory()->create());
    foreach (['saved', 'favourite'] as $action) {
        $this->put("/hub/apps/1/$action", ['from' => 'hub.recommendations'])->assertRedirect('/hub/recommendations');
        $this->get('/hub/recommendations')->assertSee('No suggestions right now');
        $this->put('/hub/recommendations/1/dismissed')->assertNotFound();
        $this->delete('/hub/apps/1/saved', ['from' => 'https://invalid.test'])->assertRedirect('/hub/apps');
    }
    $this->put('/hub/recommendations/1/dismissed?next=x')->assertStatus(422);
    $this->put('/hub/recommendations/0/dismissed')->assertNotFound();
    $this->put('/hub/settings/recommendations', ['enabled' => '1', 'rule' => 5])->assertStatus(422);
    $this->put('/hub/settings/recommendations', ['enabled' => ['1']])->assertStatus(422);
    $this->assertDatabaseCount('recommendation_dismissals', 0);
});

it('bounds dashboard and dedicated ranking across batches with stable ties', function () {
    $user = User::factory()->create();
    $actor = User::factory()->create(['role' => Role::Applications]);
    $this->actingAs($user)->patch('/hub/settings/preferences', ['industry' => 'education', 'interests' => ['training']]);
    foreach (range(2, 124) as $i) {
        $name = match ($i) {
            122 => 'Alpha',123 => 'alpha',124 => 'Zebra',default => 'Sample'
        };
        DB::table('solutions')->insert(['slug' => "sample-$i", 'name' => $name, 'category' => 'Learning']);
        DB::table('recommendation_mappings')->insert(['solution_id' => $i, 'slug' => "sample-$i", 'interests' => $i >= 122 ? '["training"]' : '[]', 'industries' => $i === 2 ? '[]' : '["education"]', 'featured' => $i === 2, 'retired' => 0, 'display_order' => $i === 124 ? 0 : 1, 'actor' => $actor->id, 'created_at' => now()]);
    }
    DB::enableQueryLog();
    $start = hrtime(true);
    $result = Recommendations::forMember($user, 1000);
    $queries = count(DB::getQueryLog());
    file_put_contents('php://stderr', sprintf("ranking 123 candidates %d queries %.2f ms\n", $queries, (hrtime(true) - $start) / 1e6));
    DB::disableQueryLog();
    expect($queries)->toBeLessThanOrEqual(7);
    expect($result['items']->pluck('id')->all())->toBe([124, 122, 123, 3, 4, 5, 6, 7, 8, 9, 10, 11]);
    $this->get('/hub')->assertViewHas('suggestions', fn ($r) => $r['items']->count() === 3);
});
it('checks CSRF on every recommendation control', function () {
    $this->actingAs(User::factory()->create());
    app()['env'] = 'local';
    $this->put('/hub/settings/recommendations', ['enabled' => '0'])->assertStatus(419);
    $this->put('/hub/recommendations/1/dismissed')->assertStatus(419);
    $this->delete('/hub/recommendations/1/dismissed')->assertStatus(419);
    $this->delete('/hub/recommendations/dismissed')->assertStatus(419);
});

it('requires active membership for recommendation writes', function (string $state) {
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
    $this->put('/hub/recommendations/1/dismissed')->assertStatus($status);
    $this->put('/hub/settings/recommendations', ['enabled' => '0'])->assertStatus($status);
    $this->assertDatabaseCount('recommendation_dismissals', 0);
    $this->assertDatabaseCount('member_preferences', 0);
})->with(['guest', 'unverified', 'suspended', 'deletion', 'mfa', 'expired', 'revoked']);

it('rejects missing activation evidence, replayed factors and production management', function () {
    $otp = new Google2FA;
    $staff = User::factory()->create(['role' => Role::Super, 'totp_secret' => $otp->generateSecretKey(32)]);
    $code = $otp->getCurrentOtp($staff->totp_secret);
    expect(RecommendationGovernance::manage($staff->id, 'password', $code, 'map', recMap()))->not->toBeNull();
    expect(RecommendationGovernance::manage($staff->id, 'password', $code, 'inspect', []))->toBeNull();
    $user = User::factory()->create();
    DB::table('recommendation_rules')->update(['activator' => $staff->id]);
    expect(Recommendations::forMember($user)['items'])->toBeEmpty();
    app()['env'] = 'production';
    expect(recOperation('inspect', []))->toBeNull();
});
it('protects recommendation page metadata and limits writes per account', function () {
    $this->actingAs(User::factory()->create());
    $this->get('/hub/recommendations')->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertHeader('Content-Security-Policy')->assertHeader('Referrer-Policy', 'no-referrer');
    foreach (range(1, 30) as $i) {
        $this->delete('/hub/recommendations/dismissed')->assertRedirect('/hub/recommendations');
    }
    $this->put('/hub/settings/recommendations', ['enabled' => '0'])->assertStatus(429);
    $this->actingAs(User::factory()->create())->put('/hub/settings/recommendations', ['enabled' => '0'])->assertRedirect('/hub/recommendations');
});
