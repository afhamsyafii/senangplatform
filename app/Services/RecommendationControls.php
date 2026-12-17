<?php

namespace App\Services;

use App\Identity\Sessions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class RecommendationControls
{
    public static function change(Request $request, ?int $id): string
    {
        return DB::transaction(function () use ($request, $id) {
            $user = Sessions::locked($request);
            abort_unless($user->hasVerifiedEmail() && ! $user->deletion_requested_at, 403);
            $owner = ['user_id' => $user->id];
            if ($request->routeIs('hub.personalisation')) {
                $prefs = MemberPreferences::read($user);
                DB::table('member_preferences')->updateOrInsert($owner, ['personalised' => $request->boolean('enabled'), 'created_at' => $prefs['created_at'] ?? now(), 'updated_at' => now()]);

                return __('Personalisation updated.');
            }
            $rows = DB::table('recommendation_dismissals')->where($owner);
            if ($id !== null) {
                $rows->where('solution_id', $id);
            }
            if ($request->isMethod('DELETE')) {
                $rows->delete();

                return $id === null ? __('All dismissals cleared.') : __('Dismissal cleared.');
            }
            if (! $rows->exists()) {
                PublicCatalogue::products()->whereKey($id)->lockForUpdate()->firstOrFail();
                abort_unless(Recommendations::forMember($user)['items']->contains('id', $id), 404);
                DB::table('recommendation_dismissals')->insert($owner + ['solution_id' => $id, 'dismissed_at' => now()]);
            }

            return __('Recommendation dismissed.');
        }, 3);
    }
}
