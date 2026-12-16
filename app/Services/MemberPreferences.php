<?php

namespace App\Services;

use App\Identity\Sessions;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

final class MemberPreferences
{
    public const OPTIONS = [
        'purpose' => ['personal' => 'Personal productivity', 'business' => 'Business management', 'learning' => 'Education and learning', 'community' => 'Community management', 'explore' => 'Exploring digital tools'],
        'industry' => ['education' => 'Education', 'retail' => 'Retail', 'technology' => 'Technology', 'services' => 'Professional services', 'nonprofit' => 'Nonprofit', 'other' => 'Other'],
        'organisation_size' => ['solo' => 'Just me', 'small' => '2–10 people', 'medium' => '11–50 people', 'large' => '51–250 people', 'enterprise' => 'More than 250 people'],
        'interests' => ['finance' => 'Accounting and finance', 'productivity' => 'AI and productivity', 'commerce' => 'Sales and commerce', 'networking' => 'Professional networking', 'training' => 'Education and training', 'community' => 'Community management', 'care' => 'Welfare and care'],
    ];

    public static function read(User $user): array
    {
        $row = (array) DB::table('member_preferences')->where('user_id', $user->id)->first();
        $row['interests'] = json_decode($row['interests'] ?? '[]', true, flags: JSON_THROW_ON_ERROR);

        return $row;
    }

    public static function save(Request $request, bool $skip): void
    {
        $rules = ['user_id' => 'missing', 'role' => 'missing', 'completed_at' => 'missing', 'skipped_at' => 'missing'];
        if (! $skip) {
            foreach (self::OPTIONS as $field => $options) {
                if ($field === 'interests') {
                    $rules[$field] = ['sometimes', 'array', 'list', 'max:7'];
                    $rules['interests.*'] = ['string', Rule::in(array_keys($options))];
                } else {
                    $rules[$field] = ['nullable', 'string', 'max:40', Rule::in(array_keys($options))];
                }
            }
        }
        $data = $request->validate($rules);
        DB::transaction(function () use ($request, $data, $skip) {
            // Lock the parent even when this member has no preferences yet.
            $user = Sessions::locked($request);
            abort_unless($user->hasVerifiedEmail() && ! $user->deletion_requested_at, 403);
            $now = now();
            $current = self::read($user);
            if ($skip && isset($current['completed_at'])) {
                return;
            }
            $values = $skip ? ['skipped_at' => $now] : [
                'purpose' => $data['purpose'] ?? null, 'industry' => $data['industry'] ?? null, 'organisation_size' => $data['organisation_size'] ?? null,
                'interests' => json_encode(array_values(array_unique($data['interests'] ?? [])), JSON_THROW_ON_ERROR),
                'completed_at' => $current['completed_at'] ?? $now, 'skipped_at' => null,
            ];
            DB::table('member_preferences')->updateOrInsert(['user_id' => $user->id], $values + ['updated_at' => $now, 'created_at' => $current['created_at'] ?? $now]);
        });
    }
}
