<?php

namespace App\Services;

use App\Identity\Attempts;
use App\Identity\Audit;
use App\Identity\Factors;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class RecommendationGovernance
{
    public const WEIGHTS = ['interest' => 5, 'industry' => 3, 'featured' => 1];

    public static function tags(mixed $tags, string $field): bool
    {
        $options = MemberPreferences::OPTIONS[$field];
        if (! is_array($tags) || ! array_is_list($tags) || count($tags) > count($options)) {
            return false;
        }
        foreach ($tags as $tag) {
            if (! is_string($tag) || ! isset($options[$tag])) {
                return false;
            }
        }

        return count(array_unique($tags)) === count($tags);
    }

    public static function manage(int $id, #[\SensitiveParameter] string $password, #[\SensitiveParameter] string $code, string $action, array $data): ?array
    {
        if (! app()->runningInConsole() || ! app()->environment('testing', 'local') || ! Attempts::reserve("recommendations:$id", 5, 300)) {
            return null;
        }

        return DB::transaction(function () use ($id, $password, $code, $action, $data) {
            $users = User::query();
            $users->lockForUpdate();
            $actor = $users->find($id);
            $result = null;
            $permission = $action === 'retire' ? 'map' : $action;
            if ($actor && $actor->eligible() && $actor->role->permits('recommendations.'.$permission) && $actor->matches($password) && Factors::consume($actor, $code)) {
                $result = self::apply($actor, $action, $data);
            }
            Audit::record($result === null ? 'recommendation.denied' : 'recommendation.'.$action, null, $result !== null, $actor);

            return $result;
        }, 3);
    }

    public static function active(object $rule): bool
    {
        if (! $rule->activated_at || ! self::approved($rule)) {
            return false;
        }
        if ($rule->id === 1) {
            return $rule->reason === 'SP2-ODR-004' && $rule->proposer === null && $rule->activator === null;
        }

        return $rule->proposer !== null && $rule->activator !== null && $rule->proposer !== $rule->activator;
    }

    private static function approved(object $rule): bool
    {
        foreach (self::WEIGHTS as $key => $weight) {
            if ($weight !== $rule->$key) {
                return false;
            }
        }

        return true;
    }

    private static function apply(User $actor, string $action, array $data): ?array
    {
        $rules = DB::table('recommendation_rules');
        $state = DB::table('recommendation_state')->where('scope', 'hub');
        $maps = DB::table('recommendation_mappings');
        if ($action === 'inspect') {
            return ['active' => $state->value('rule_id'), 'rules' => $rules->orderByDesc('id')->get(), 'revisions' => $maps->orderByDesc('id')->get()];
        }
        if ($action === 'propose') {
            $reason = $data['reason'] ?? null;
            if (! is_string($reason) || ! preg_match('/\A[A-Za-z0-9][A-Za-z0-9 _-]{0,119}\z/D', $reason) || count($data) !== 4) {
                return null;
            }
            foreach (self::WEIGHTS as $key => $value) {
                if (($data[$key] ?? null) !== $value) {
                    return null;
                }
            }

            return ['version' => $rules->insertGetId(self::WEIGHTS + ['reason' => $reason, 'proposer' => $actor->id, 'created_at' => now()])];
        }
        if ($action === 'activate') {
            $current = $state->lockForUpdate()->first();
            if (! $current || ($data['current'] ?? null) !== $current->rule_id || ! is_int($data['version'] ?? null) || count($data) !== 2) {
                return null;
            }
            $pending = $rules->where('id', $data['version'])->whereNull('activated_at')->lockForUpdate()->first();
            if (! $pending || ! $pending->proposer || $pending->proposer === $actor->id || ! self::approved($pending)) {
                return null;
            }
            $rules->update(['activated_at' => now(), 'activator' => $actor->id]);
            $state->update(['rule_id' => $pending->id]);

            return ['active' => $pending->id];
        }
        // No real-product approval exists. Only isolated test fixtures may acquire mappings.
        if (! app()->environment('testing') || ! in_array($action, ['map', 'retire'], true) || ! is_int($data['solution'] ?? null)) {
            return null;
        }
        $product = DB::table('solutions')->where('id', $data['solution'])->lockForUpdate()->first();
        if (! $product) {
            return null;
        }
        $last = $maps->where('solution_id', $product->id)->latest('id')->lockForUpdate()->first();
        if (($data['revision'] ?? null) !== ($last->id ?? 0)) {
            return null;
        }
        if ($action === 'retire') {
            if (! $last || $last->retired || count($data) !== 2) {
                return null;
            }
            $data += ['interests' => [], 'industries' => [], 'featured' => false, 'order' => 0];
        }
        if (count($data) !== 6 || ! self::tags($data['interests'] ?? null, 'interests') || ! self::tags($data['industries'] ?? null, 'industry') ||
           ! is_bool($data['featured'] ?? null) || ! is_int($data['order'] ?? null) || $data['order'] < 0 || $data['order'] > 1000000) {
            return null;
        }

        return ['revision' => DB::table('recommendation_mappings')->insertGetId([
            'solution_id' => $product->id, 'slug' => $product->slug, 'actor' => $actor->id, 'created_at' => now(), 'retired' => $action === 'retire',
            'interests' => json_encode($data['interests'], JSON_THROW_ON_ERROR), 'industries' => json_encode($data['industries'], JSON_THROW_ON_ERROR),
            'featured' => $data['featured'], 'display_order' => $data['order'],
        ])];
    }
}
