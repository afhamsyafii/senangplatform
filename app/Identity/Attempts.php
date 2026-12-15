<?php

namespace App\Identity;

use Illuminate\Support\Facades\DB;

final class Attempts
{
    // One shared writer, independent of application cache. Always reserve before expensive work.
    public static function reserve(string $scope, int $limit, int $seconds = 60): bool
    {
        $bucket = hash_hmac('sha256', 'identity-budget:'.$scope, config('app.key'));
        try {
            return DB::transaction(function () use ($bucket, $limit, $seconds) {
                $table = DB::table('identity_attempts');
                // A no-op on conflict, including concurrent first use. Never overwrite a live budget.
                $table->upsert([['bucket' => $bucket, 'used' => 0, 'expires_at' => 0]], ['bucket'], ['bucket']);
                $row = $table->where('bucket', $bucket)->lockForUpdate()->firstOrFail();
                $now = now()->timestamp;
                if ($row->expires_at <= $now) {
                    $table->update(['used' => 1, 'expires_at' => $now + $seconds]);

                    return true;
                }
                if ($row->used >= $limit) {
                    return false;
                }
                $table->increment('used');

                return true;
            }, 3);
        } catch (\Throwable) {
            logger()->warning('Identity reservation unavailable');
            abort(503);
        }
    }
}
