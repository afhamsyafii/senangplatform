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
            ->leftJoin('destination_versions as dv', function ($join) {
                $join->on('dv.id', '=', 'rs.version_id')->on('dv.solution_id', '=', 'solutions.id')->on('dv.slug', '=', 'solutions.slug')->where('dv.status', 'approved');
            })
            ->select('solutions.*', 'saved.saved_at', 'saved.favourite', 'rs.availability', 'dv.provider', 'dv.access', 'dv.id as version_id');

        return $query;
    }

    // Resolve launch availability in one batch, without placing destination URLs in cards.
    public static function prepare(iterable $products): void
    {
        $items = collect($products);
        $versions = DB::table('destination_versions')->whereIn('id', $items->pluck('version_id')->filter()->unique())->get()->keyBy('id');
        foreach ($items as $product) {
            $version = $versions->get($product->version_id);
            $product->can_launch = $product->availability === 'enabled' && Registry::target($version, $product->slug) !== null;
            $product->access_label = match ($product->availability) {
                'pending' => 'Temporarily unavailable','maintenance' => 'Maintenance','disabled' => 'Disabled','enabled' => $product->can_launch ? 'Approved external website' : 'Temporarily unavailable',default => 'Website pending verification'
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
            $v = $app && $state ? DB::table('destination_versions')->where('id', $expected)->where('solution_id', $id)->lockForUpdate()->first() : null;
            $url = $app ? Registry::target($v, $app->slug) : null;
            if (! $url) {
                Audit::record('launch.denied', $member, false, $member);

                return null;
            }
            DB::table('launch_events')->insert(['user_id' => $member->id, 'solution_id' => $id, 'version_id' => $expected, 'issued_at' => now()]);
            Audit::record('redirect.issued', $member);

            return $url;
        }, 3);
    }
}
