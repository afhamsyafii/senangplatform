<?php

namespace App\Http\Controllers\Auth;

use App\Identity\Attempts;
use App\Identity\Audit;
use App\Identity\Factors;
use App\Identity\Sessions;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class AuthenticatedSessionController
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['email' => 'required|string|email|max:255', 'password' => 'required|string|max:1024']);
        $key = User::keyFor($request->input('email'));
        $limit = 'primary:'.$key;
        if (! Attempts::reserve($limit, 5)) {
            $this->failed('login.limit', target: User::query()->where('email_key', $key)->first());
        }

        $user = DB::transaction(function () use ($key, $request) {
            /** @var User|null $user */
            $user = User::query()->where('email_key', $key)->lockForUpdate()->first();
            $password = $request->input('password');
            if (! $user) {
                Hash::make($password);

                return null;
            }
            if (! $user->matches($password) || ! $user->eligible()) {
                return null;
            }
            if (Hash::needsRehash($user->password)) {
                $user->password = Hash::make($password);
                $user->saveOrFail();
            }
            if ($user->totp_secret) {
                $request->session()->regenerate(true);
                $request->session()->put('challenge', [$user->id, $user->auth_version, now()->timestamp + 300]);
            } else {
                Sessions::login($request, $user);
            }

            return $user;
        });
        if (! $user) {
            $this->failed('login', target: User::query()->where('email_key', $key)->first());
        }

        return $user->totp_secret ? to_route('challenge') : redirect(Sessions::intended($request));
    }

    public function challenge(Request $request): View|RedirectResponse
    {
        [$id,$version,$until] = $request->session()->get('challenge', [null, null, 0]);
        if (now()->timestamp >= $until) {
            $request->session()->forget('challenge');

            return to_route('login');
        }
        if ($request->isMethod('get')) {
            return view('auth.challenge');
        }
        $request->validate(['code' => 'required|string|max:64']);
        $key = 'challenge:'.$id;
        if (! Attempts::reserve($key, 5, 300)) {
            $request->session()->forget('challenge');
            $this->failed('challenge.limit', 'code', User::query()->find($id));
        }

        $ok = DB::transaction(function () use ($request, $id, $version, $until) {
            /** @var User|null $user */
            $user = User::query()->lockForUpdate()->find($id);
            if (now()->timestamp >= $until || ! $user || ! $user->eligible() || $user->auth_version !== $version || ! Factors::consume($user, $request->input('code'), true)) {
                Audit::record('challenge', $user, false);

                return false;
            }
            $request->session()->put('via_recovery', strlen($request->input('code')) === 32);
            Sessions::login($request, $user, true);

            return true;
        });
        if (! $ok) {
            throw ValidationException::withMessages(['code' => 'Invalid or expired code.']);
        }

        return redirect(Sessions::intended($request));
    }

    private function failed(string $event, string $field = 'email', ?User $target = null): never
    {
        Audit::record($event, $target, false);
        throw ValidationException::withMessages([$field => __('auth.failed')]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Sessions::active($request->user())->where('reference', $request->session()->get('identity_ref'))->delete();
        Audit::record('logout', $request->user());
        Sessions::discard($request);

        return redirect('/');
    }
}
