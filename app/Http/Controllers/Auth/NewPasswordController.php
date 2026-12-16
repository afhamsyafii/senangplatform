<?php

namespace App\Http\Controllers\Auth;

use App\Identity\Attempts;
use App\Identity\Audit;
use App\Identity\Factors;
use App\Identity\Notice;
use App\Identity\Sessions;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

final class NewPasswordController
{
    public function create(Request $request): View
    {
        return view('auth.reset-password', compact('request'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['token' => 'required|string|max:256', 'email' => 'required|string|email|max:255', 'password' => Factors::rules()]);
        $user = ! Attempts::reserve('reset:'.User::keyFor($data['email']), 5) ? null : DB::transaction(function () use ($data) {
            /** @var User|null $user */
            $user = User::query()->where('email_key', User::keyFor($data['email']))->lockForUpdate()->first();
            if (! $user?->eligible()) {
                return null;
            }
            try {
                if (! Password::tokenExists($user, $data['token'])) {
                    return null;
                }
            } catch (\RuntimeException $error) {
                // A pre-transition bcrypt token cannot be checked with the Argon2id repository.
                if ($error instanceof QueryException) {
                    throw $error;
                }

                return null;
            }
            $user->password = Hash::make($data['password']);
            Sessions::revoke($user);
            Audit::record('password.reset', $user);

            return $user;
        });
        if (! $user) {
            Audit::record('password.reset', null, false);
            throw ValidationException::withMessages(['email' => __('passwords.token')]);
        }
        event(new PasswordReset($user));
        Notice::deliver($user, 'Your password was reset.');

        return to_route('login')->with('status', __('passwords.reset'));
    }
}
