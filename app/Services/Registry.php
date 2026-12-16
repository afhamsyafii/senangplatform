<?php

namespace App\Services;

use App\Identity\Attempts;
use App\Identity\Audit;
use App\Identity\Factors;
use App\Models\User;
use App\Support\Destination;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

final class Registry
{
    public const ACCESS = ['website' => 'External website', 'account' => 'Separate account required'];

    private const LINKS = ['website', 'launch', 'login', 'registration', 'support'];

    public static function canonical(string $url): bool
    {
        return strlen($url) <= 2048 && filter_var($url, FILTER_VALIDATE_URL) !== false &&
        preg_match('~\Ahttps://(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z]{2,}(?:/[a-zA-Z0-9_-]+)*/?\z~D', $url) === 1;
    }

    public static function digest(object $v): string
    {
        return hash('sha256', json_encode([(int) $v->id, (int) $v->solution_id, $v->slug, (int) $v->proposer, $v->submitted_at, $v->provider, $v->access, $v->proposal], JSON_THROW_ON_ERROR));
    }

    private static function seal(object $v): string
    {
        return hash_hmac('sha256', self::digest($v).'|'.$v->reviewer.'|'.$v->reviewed_at, config('app.key'));
    }

    // Keep evidence on the same snapshot as the version, without multiplying catalogue rows.
    public static function versions(): Builder
    {
        $query = DB::table('destination_versions as v')->select('v.*');
        foreach (['propose' => 'proposer', 'approve' => 'reviewer'] as $action => $actor) {
            $query->selectSub(DB::table('registry_actions')->select('digest')
                ->whereColumn('version_id', 'v.id')->whereColumn('actor', 'v.'.$actor)
                ->where('action', $action)->orderBy('id')->limit(1), $action.'_digest');
        }

        return $query->whereNotExists(fn ($q) => $q->selectRaw('1')->from('registry_actions')
            ->whereColumn('version_id', 'v.id')->where('action', 'revoke'));
    }

    public static function reviewed(?object $v, int $solution, string $slug): bool
    {
        if (! $v || (int) $v->solution_id !== $solution || $v->slug !== $slug
            || $v->status !== 'approved' || ! $v->reviewer || ! $v->reviewed_at
            || $v->reviewer == $v->proposer || blank(config('app.key'))) {
            return false;
        }
        try {
            $data = json_decode($v->proposal, true, flags: JSON_THROW_ON_ERROR);
            $digest = self::digest($v);
        } catch (\JsonException) {
            return false;
        }

        return is_array($data) && $digest === ($v->propose_digest ?? null)
            && $digest === ($v->approve_digest ?? null)
            && hash_equals(self::seal($v), (string) $v->seal)
            && ($data['provider'] ?? null) === $v->provider
            && ($data['access'] ?? null) === $v->access && self::valid($data);
    }

    public static function target(?object $v, int $solution, string $slug): ?string
    {
        if (! self::reviewed($v, $solution, $slug)) {
            return null;
        }
        $url = json_decode($v->proposal, true)['launch'] ?? null;
        if (! app()->environment('testing') || config('platform.synthetic_launch') !== true || ! is_string($url) || ! self::canonical($url) || $url !== 'https://launch.example.test/open') {
            return null;
        }

        return Destination::product($slug, $url);
    }

    private static function valid(array $data): bool
    {
        $rules = ['provider' => ['nullable', 'string', 'max:120'], 'access' => ['nullable', Rule::in(array_keys(self::ACCESS))], 'evidence' => 'required|string|max:500', 'reason' => 'required|string|max:300'];
        foreach (self::LINKS as $key) {
            $rules[$key] = in_array($key, ['website', 'launch'], true) ? 'required|string' : 'nullable|string';
            if (isset($data[$key]) && (! is_string($data[$key]) || ! self::canonical($data[$key]))) {
                return false;
            }
        }

        return ! array_diff_key($data, $rules) && Validator::make($data, $rules)->passes();
    }

    // Private console only. Authentication failures and rejected transitions commit the consumed TOTP.
    public static function manage(int $actorId, #[\SensitiveParameter] string $password, #[\SensitiveParameter] string $code, string $action, int $solution, array $data = []): ?array
    {
        if (! app()->environment('local', 'testing') || ! Attempts::reserve("registry:$actorId", 5, 300)) {
            return null;
        }

        return DB::transaction(function () use ($actorId, $password, $code, $action, $solution, $data) {
            $users = User::query();
            $users->lockForUpdate();
            $actor = $users->find($actorId);
            $permission = match ($action) {
                'propose' => 'registry.propose','inspect' => 'registry.inspect',default => 'registry.review'
            };
            if (! $actor || ! $actor->eligible() || ! $actor->role->permits($permission) || ! $actor->matches($password) || ! Factors::consume($actor, $code)) {
                Audit::record('registry.denied', null, false, $actor);

                return null;
            }
            $app = DB::table('solutions')->where('id', $solution)->lockForUpdate()->first();
            $result = $app ? self::transition($actor, $app, $action, $data) : null;
            Audit::record($result === null ? 'registry.denied' : 'registry.'.$action, null, $result !== null, $actor);

            return $result;
        });
    }

    private static function transition(User $actor, object $app, string $action, array $data): ?array
    {
        $versions = DB::table('destination_versions')->where('solution_id', $app->id);
        $state = DB::table('registry_state')->where('solution_id', $app->id);
        if ($action === 'inspect') {
            return ['state' => $state->first(), 'versions' => $versions->orderByDesc('id')->get()->map(function ($v) {
                $v->digest = self::digest($v);
                unset($v->seal);

                return $v;
            })->all(), 'actions' => DB::table('registry_actions')->whereIn('version_id', $versions->select('id'))->orderBy('id')->get()->all()];
        }
        if ($action === 'propose') {
            if (! self::valid($data)) {
                return null;
            }
            $id = DB::table('destination_versions')->insertGetId(['solution_id' => $app->id, 'slug' => $app->slug, 'proposer' => $actor->id, 'submitted_at' => now(), 'provider' => $data['provider'] ?? null, 'access' => $data['access'] ?? null, 'proposal' => json_encode($data, JSON_THROW_ON_ERROR)]);
            $v = $versions->where('id', $id)->firstOrFail();
        } else {
            $v = $versions->where('id', $data['version'] ?? 0)->lockForUpdate()->first();
            if (! $v || ! hash_equals(self::digest($v), (string) ($data['digest'] ?? ''))) {
                return null;
            }
            if (in_array($action, ['approve', 'reject'], true)) {
                if ($v->status !== 'pending' || $actor->id == $v->proposer || $v->slug !== $app->slug || ! self::valid(json_decode($v->proposal, true, flags: JSON_THROW_ON_ERROR))) {
                    return null;
                }
                $original = DB::table('registry_actions')->where(['version_id' => $v->id, 'action' => 'propose'])->value('digest');
                if ($original !== self::digest($v)) {
                    return null;
                }
                $v->reviewer = $actor->id;
                $v->reviewed_at = now()->toDateTimeString();
                $versions->update(['reviewer' => $actor->id, 'reviewed_at' => $v->reviewed_at, 'status' => $action === 'approve' ? 'approved' : 'rejected', 'seal' => $action === 'approve' ? self::seal($v) : null]);
                // The first independent review can publish metadata without enabling launch.
                if ($action === 'approve' && ! $state->exists()) {
                    DB::table('registry_state')->insert(['solution_id' => $app->id, 'version_id' => $v->id, 'availability' => 'pending']);
                }
            } elseif ($v->status === 'approved' && $action === 'activate') {
                if ($actor->id == $v->proposer || ! self::target(self::versions()->where('v.id', $v->id)->first(), $app->id, $app->slug) || ! PublicCatalogue::products()->whereKey($app->id)->exists()) {
                    return null;
                }
                DB::table('registry_state')->updateOrInsert(['solution_id' => $app->id], ['version_id' => $v->id, 'availability' => 'enabled']);
            } elseif ($v->status === 'approved' && $action === 'revoke') {
                $versions->update(['status' => 'revoked']);
                $state->where('version_id', $v->id)->update(['version_id' => null, 'availability' => 'disabled']);
            } elseif (in_array($action, ['disable', 'maintenance'], true) && $state->value('version_id') == $v->id) {
                $state->update(['availability' => $action === 'disable' ? 'disabled' : 'maintenance']);
            } else {
                return null;
            }
        }
        $result = ['version' => $v->id, 'digest' => self::digest($v)];
        DB::table('registry_actions')->insert(['version_id' => $v->id, 'actor' => $actor->id, 'action' => $action, 'digest' => $result['digest'], 'occurred_at' => now()]);

        return $result;
    }
}
