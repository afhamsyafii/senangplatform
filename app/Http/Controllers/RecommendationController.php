<?php

namespace App\Http\Controllers;

use App\Services\PublicCatalogue;
use App\Services\RecommendationControls;
use App\Services\Recommendations;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class RecommendationController
{
    public function index(Request $request): View
    {
        try {
            return DB::transaction(function () use ($request) {
                $user = $request->user();
                $visible = PublicCatalogue::products()->select('solutions.id', 'solutions.name');
                $dismissals = DB::table('recommendation_dismissals as d')->where('d.user_id', $user->id)
                    ->leftJoinSub($visible, 'visible', 'visible.id', '=', 'd.solution_id')
                    ->orderByDesc('d.dismissed_at')->orderBy('d.solution_id')->paginate(12, ['d.solution_id', 'visible.name']);

                return view('hub.recommendations', Recommendations::forMember($user) + compact('dismissals'));
            });
        } catch (QueryException) {
            abort(503);
        }
    }

    public function change(Request $request, ?int $application = null): RedirectResponse
    {
        $toggle = $request->routeIs('hub.personalisation');
        abort_if($request->query() || $request->except($toggle ? ['_method', '_token', 'enabled'] : ['_method', '_token']) !== [], 422);
        if ($toggle) {
            abort_unless(in_array($request->input('enabled'), ['0', '1'], true), 422);
        }
        try {
            $message = RecommendationControls::change($request, $application);
        } catch (QueryException) {
            abort(503);
        }

        return to_route('hub.recommendations')->with('status', $message);
    }
}
