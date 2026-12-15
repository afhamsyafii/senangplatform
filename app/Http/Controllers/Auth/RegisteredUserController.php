<?php

namespace App\Http\Controllers\Auth;

use App\Identity\Audit;
use App\Identity\Factors;
use App\Identity\Notice;
use App\Identity\Sessions;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

final class RegisteredUserController
{
    public static function enabled(): bool
    {
        return config('platform.registration') && config('platform.registration_ready') && filled(config('platform.terms_version')) && Notice::available();
    }

    public function create(): View
    {
        abort_unless(self::enabled(), 404);

        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(self::enabled(), 404);
        $request->validate(['name' => 'required|string|max:255', 'email' => 'required|string|email|max:254', 'password' => Factors::rules(), 'terms' => 'accepted', 'version' => ['required', 'string', Rule::in([config('platform.terms_version')])]]);
        try {
            $user = DB::transaction(function () use ($request) {
                $user = new User(['name' => $request->input('name'), 'email' => mb_strtolower($request->input('email')), 'password' => Hash::make($request->input('password'))]);
                $user->terms_version = config('platform.terms_version');
                $user->accepted_at = now();
                $user->saveOrFail();
                Audit::record('registration', $user);
                Sessions::login($request, $user);

                return $user;
            });
        } catch (UniqueConstraintViolationException) {
            Audit::record('registration', null, false);

            return to_route('login')->with('status', 'Unable to register. Sign in or request a password reset.');
        }
        event(new Registered($user));

        return to_route('verification.notice');
    }
}
