<?php

namespace App\Http\Controllers\Auth;

use App\Identity\Attempts;
use App\Identity\Audit;
use App\Identity\Notice;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Timebox;

final class PasswordResetLinkController
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['email' => 'required|string|email|max:255']);
        (new Timebox)->call(function () use ($request) {
            try {
                if (Notice::available() && Attempts::reserve('forgot:'.User::keyFor($request->input('email')), 5)) {
                    DB::transaction(function () use ($request) {
                        /** @var User|null $user */
                        $user = User::query()->where('email_key', User::keyFor($request->input('email')))->lockForUpdate()->first();
                        if ($user?->eligible()) {
                            Password::sendResetLink(['email' => $user->email]);
                        }
                    });
                }
            } catch (\Throwable) {
                logger()->warning('Password recovery transport unavailable');
            }
        }, 350000);
        Audit::record('reset.request');

        return back()->with('status', Notice::available() ? 'Request received. Eligible accounts can continue through the test inbox.' : 'Password recovery is currently unavailable.');
    }
}
