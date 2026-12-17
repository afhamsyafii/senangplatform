<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

final class Recommendations
{
    // Keep only the best K lightweight candidates, then hydrate and verify one display batch.
    public static function forMember(User $member, int $limit = 12): array
    {
        return DB::transaction(function () use ($member, $limit) {
            $prefs = MemberPreferences::read($member);
            $enabled = (bool) ($prefs['personalised'] ?? true);
            $rule = DB::table('recommendation_state as s')->join('recommendation_rules as r', 's.rule_id', '=', 'r.id')
                ->where('s.scope', 'hub')->whereNotNull('r.activated_at')->select('r.*')->first();
            $ranked = [];
            if ($rule && RecommendationGovernance::approved($rule)) {
                $ranked = self::rank($member, $rule, $enabled && isset($prefs['completed_at']) ? $prefs : [], max(1, min(12, $limit)));
            }
            $items = collect();
            if ($ranked) {
                $products = Marketplace::catalogue($member)->whereKey(array_column($ranked, 'id'))->get()->keyBy('id');
                foreach ($ranked as $candidate) {
                    if ($product = $products->get($candidate['id'])) {
                        $product->setAttribute('reasons', $candidate['reasons']);
                        $items->push($product);
                    }
                }
                Marketplace::prepare($items);
            }

            return ['items' => $items, 'enabled' => $enabled, 'matched' => isset($ranked[0]) && $ranked[0]['matched']];
        });
    }

    private static function rank(User $member, object $rule, array $prefs, int $limit): array
    {
        $latest = DB::table('recommendation_mappings')->selectRaw('MAX(id) as revision')->groupBy('solution_id');
        $query = PublicCatalogue::products();
        $query->join('recommendation_mappings as m', 'solutions.id', '=', 'm.solution_id')
            ->joinSub($latest, 'current_map', 'current_map.revision', '=', 'm.id')
            ->where('m.retired', false)
            ->whereNotIn('solutions.id', DB::table('user_applications')->where('user_id', $member->id)->select('solution_id'))
            ->whereNotIn('solutions.id', DB::table('recommendation_dismissals')->where('user_id', $member->id)->select('solution_id'))
            ->select('solutions.id', 'solutions.name', 'solutions.slug', 'm.slug as mapped_slug', 'm.interests', 'm.industries', 'm.featured', 'm.display_order');
        $best = [];
        $personal = false;
        foreach ($query->toBase()->lazyById(100, 'solutions.id', 'id') as $app) {
            if ($app->slug !== $app->mapped_slug || ! in_array($app->featured, [0, 1], true) || $app->display_order < 0 || $app->display_order > 1000000) {
                continue;
            }
            $match = self::match($prefs, $rule, $app);
            if (! $match || ($personal && ! $match['matched'])) {
                continue;
            }
            if (! $personal && $match['matched']) {
                $best = [];
                $personal = true;
            }
            $best[] = $match + ['id' => $app->id, 'order' => $app->display_order, 'name' => mb_strtolower($app->name, 'UTF-8')];
            usort($best, static fn ($a, $b) => ($b['score'] <=> $a['score']) ?: ($a['order'] <=> $b['order']) ?: strcmp($a['name'], $b['name']) ?: ($a['id'] <=> $b['id']));
            if (count($best) > $limit) {
                array_pop($best);
            }
        }

        return $best;
    }

    private static function match(array $prefs, object $rule, object $app): ?array
    {
        $interests = json_decode($app->interests);
        $industries = json_decode($app->industries);
        if (! RecommendationGovernance::tags($interests, 'interests') || ! RecommendationGovernance::tags($industries, 'industry')) {
            return null;
        }
        $score = 0;
        $reasons = [];
        foreach (MemberPreferences::OPTIONS['interests'] as $key => $label) {
            if (in_array($key, $interests, true) && in_array($key, (array) ($prefs['interests'] ?? []), true)) {
                $score += $rule->interest;
                $reasons[] = __('Matches your interest in :interest.', ['interest' => __($label)]);
                break;
            }
        }
        $industry = $prefs['industry'] ?? null;
        if (in_array($industry, $industries, true)) {
            $score += $rule->industry;
            $reasons[] = __('Matches your industry selection of :industry.', ['industry' => __(MemberPreferences::OPTIONS['industry'][$industry])]);
        }
        $matched = $score > 0;
        if ($app->featured) {
            $score += $rule->featured;
            $reasons[] = __('Featured application.');
        }

        return $score ? compact('score', 'reasons', 'matched') : null;
    }
}
