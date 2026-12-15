<?php

namespace App\Identity;

use App\Models\User;
use Illuminate\Support\Facades\DB;

final class Audit
{
    public static function record(string $event, ?User $target = null, bool $success = true, ?User $actor = null): void
    {
        DB::table('identity_events')->insert(['event' => $event, 'target' => $target?->id, 'actor' => $actor->id ?? ($success ? $target?->id : null), 'outcome' => $success ? 'success' : 'denied', 'occurred_at' => now()]);
    }
}
