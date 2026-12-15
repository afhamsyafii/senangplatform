<?php

namespace App\Http\Controllers\Auth;

use App\Identity\Audit;
use App\Identity\Sessions;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

final class VerifyEmailController
{
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $user = Sessions::locked($request);
            abort_unless(hash_equals(sha1($user->email), $request->route('hash')), 403);
            if (! $user->hasVerifiedEmail() && $user->markEmailAsVerified()) {
                Audit::record('verified', $user);
                event(new Verified($user));
            }
        });

        return redirect('/dashboard?verified=1');
    }
}
