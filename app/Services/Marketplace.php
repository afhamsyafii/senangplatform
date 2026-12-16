<?php

namespace App\Services;

use App\Identity\Audit;
use App\Identity\Sessions;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class Marketplace
{
    public static function catalogue(User $user): Builder
    {
        $query = PublicCatalogue::products();
        $query
            ->leftJoin('user_applications as saved', fn ($join) => $join->on('saved.solution_id', '=', 'solutions.id')->where('saved.user_id', $user->id))
            ->leftJoin('registry_state as rs', 'rs.solution_id', '=', 'solutions.id')
            ->select('solutions.*', 'saved.saved_at', 'saved.favourite', 'rs.availability', 'rs.version_id');

        return $query;
    }

    // Only current, published pointers need seal verification. Resolve before SQL counts and paging.
    public static function filter(Builder $query, array $filters): array
    {
        $providers = [];
        $ids = ['provider' => [], 'access' => []];
        $visible = PublicCatalogue::products()->select('solutions.id', 'solutions.slug');
        $versions = Registry::versions()
            ->join('registry_state as state', 'state.version_id', '=', 'v.id')
            ->joinSub($visible, 'visible', 'visible.id', '=', 'state.solution_id')
            ->where('v.status', 'approved')
            ->addSelect('visible.id as product_id', 'visible.slug as product_slug');

        foreach ($versions->lazyById(100, 'v.id', 'id') as $v) {
            if (! Registry::reviewed($v, $v->product_id, $v->product_slug)) {
                continue;
            }
            if ($v->provider !== null) {
                $providers['value:'.$v->provider] = $v->provider;
            }
            foreach (array_keys($ids) as $key) {
                if (! isset($filters[$key]) || $v->{$key} === null) {
                    continue;
                }
                $value = $key === 'provider' ? 'value:'.$v->provider : $v->access;
                if ($filters[$key] === 'unknown' || $filters[$key] === $value) {
                    $ids[$key][] = $v->id;
                }
            }
        }
        foreach ($ids as $key => $matches) {
            if (! isset($filters[$key])) {
                continue;
            }
            if ($filters[$key] === 'unknown') {
                $query->where(fn ($q) => $q->whereNull('rs.version_id')->orWhereIntegerNotInRaw('rs.version_id', $matches));
            } else {
                $query->whereIntegerInRaw('rs.version_id', $matches);
            }
        }
        asort($providers, SORT_NATURAL | SORT_FLAG_CASE);

        return $providers;
    }

    public static function prepare(iterable $products): void
    {
        $items = collect($products);
        $versions = Registry::versions()->whereIn('v.id', $items->pluck('version_id')->filter()->unique())->get()->keyBy('id');
        foreach ($items as $product) {
            $version = $versions->get($product->version_id);
            $trusted = Registry::reviewed($version, $product->id, $product->slug);
            $product->provider = $trusted ? $version->provider : null;
            $product->access = $trusted ? $version->access : null;
            $product->can_launch = $product->availability === 'enabled' && Registry::target($version, $product->id, $product->slug) !== null;
            $product->access_label = match ($product->availability) {
                'pending' => 'Temporarily unavailable',
                'maintenance' => 'Maintenance',
                'disabled' => 'Disabled',
                'enabled' => $product->can_launch ? 'Approved external website' : 'Temporarily unavailable',
                default => 'Website pending verification',
            };
        }
    }

    public static function recent(User $user): Builder
    {
        $last = DB::table('launch_events')->where('user_id', $user->id)->groupBy('solution_id')->select('solution_id')->selectRaw('MAX(issued_at) as latest');

        $query = self::catalogue($user);
        $query->joinSub($last, 'history', 'history.solution_id', '=', 'solutions.id')->addSelect('history.latest')->orderByDesc('history.latest')->orderBy('solutions.id');

        return $query;
    }

    private static function member(Request $request): User
    {
        $user = Sessions::locked($request);
        abort_unless($user->hasVerifiedEmail() && ! $user->deletion_requested_at, 403);

        return $user;
    }

    public static function change(Request $request, int $id): void
    {
        DB::transaction(function () use ($request, $id) {
            $member = self::member($request);
            $key = ['user_id' => $member->id, 'solution_id' => $id];
            $saved = DB::table('user_applications')->where($key);
            $star = $request->routeIs('hub.favourite', 'hub.unfavourite');
            if ($request->isMethod('DELETE')) {
                if ($star) {
                    $saved->update(['favourite' => false]);
                } else {
                    $saved->delete();
                }

                return;
            }
            PublicCatalogue::products()->whereKey($id)->lockForUpdate()->firstOrFail();
            if (! $saved->exists()) {
                DB::table('user_applications')->insert($key + ['favourite' => $star, 'saved_at' => now()]);
            } elseif ($star) {
                $saved->update(['favourite' => true]);
            }
        }, 3);
    }

    public static function clear(Request $request): void
    {
        DB::transaction(function () use ($request) {
            $member = self::member($request);
            DB::table('launch_events')->where('user_id', $member->id)->delete();
            Audit::record('history.cleared', $member);
        });
    }

    public static function launch(Request $request, int $id, int $expected): ?string
    {
        return DB::transaction(function () use ($request, $id, $expected) {
            $member = self::member($request);
            $app = PublicCatalogue::products()->whereKey($id)->lockForUpdate()->first();
            $state = DB::table('registry_state')->where('solution_id', $id)->where('availability', 'enabled')->where('version_id', $expected)->lockForUpdate()->first();
            $v = $app && $state ? Registry::versions()->where('v.id', $expected)->where('v.solution_id', $id)->lockForUpdate()->first() : null;
            $url = $app ? Registry::target($v, $id, $app->slug) : null;
            if (! $url) {
                // Resolve historical IDs even after unpublication or revocation. Never trust a submitted ID alone.
                $solution = DB::table('solutions')->where('id', $id)->value('id');
                $reviewed = DB::table('destination_versions as v')
                    ->join('registry_actions as evidence', 'evidence.version_id', '=', 'v.id')
                    ->where('v.solution_id', $id)->where('v.id', $expected)
                    ->where('evidence.action', 'approve')->value('v.id');
                Audit::launch($member, false, $solution, $reviewed);

                return null;
            }
            DB::table('launch_events')->insert(['user_id' => $member->id, 'solution_id' => $id, 'version_id' => $expected, 'issued_at' => now()]);
            Audit::launch($member, true, $id, $expected);

            return $url;
        }, 3);
    }
}
