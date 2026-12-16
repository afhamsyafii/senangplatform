<?php

namespace App\Http\Controllers\Auth;

use App\Identity\Audit;
use App\Identity\Factors;
use App\Identity\Notice;
use App\Identity\Role;
use App\Identity\Sessions;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use PragmaRX\Google2FA\Google2FA;

final class SecurityController
{
    public function index(Request $request): View
    {
        return view('profile.security', ['user' => $request->user(), 'sessions' => Sessions::active($request->user())->orderByDesc('seen')->get()]);
    }

    public function revoke(Request $request, string $reference): RedirectResponse
    {
        DB::transaction(function () use ($request, $reference) {
            $user = Sessions::locked($request);
            $own = Sessions::active($user);
            $current = $request->session()->get('identity_ref');
            if ($reference === 'others') {
                $own->where('reference', '!=', $current)->delete();
            } else {
                abort_unless($reference !== $current && $own->where('reference', $reference)->delete(), 404);
            }
            Audit::record('session.revoke', $user);
        });

        return to_route('security')->with('status', 'Sessions updated.');
    }

    public function setup(Request $request): View
    {
        abort_if($request->user()->totp_secret, 409);
        $secret = (new Google2FA)->generateSecretKey(32);
        $request->session()->put('setup', [encrypt($secret), now()->timestamp + 600]);

        return view('auth.setup', compact('secret'));
    }

    public function change(Request $request, string $action): Response|RedirectResponse
    {
        $request->validate(['password' => 'required|string|max:1024', 'code' => 'required|string|max:32']);
        $codes = DB::transaction(function () use ($request, $action) {
            $user = Sessions::locked($request);
            abort_unless($user->matches($request->input('password')), 403);
            if ($action === 'enrol') {
                [$secret,$until] = $request->session()->get('setup', [null, 0]);
                abort_if($user->totp_secret || $until <= now()->timestamp, 409);
                $user->totp_secret = decrypt($secret);
            }
            if (! Factors::consume($user, $request->input('code'))) {
                throw ValidationException::withMessages(['code' => 'Enter a fresh authenticator code.']);
            }
            if ($action === 'disable') {
                abort_unless($user->role === Role::Member, 403);
                $user->totp_secret = $user->last_step = $user->recovery = null;
                $codes = [];
            } else {
                $codes = Factors::issue($user);
            }
            Sessions::revoke($user, $request);
            Audit::record('mfa.'.$action, $user);

            return $codes;
        });
        Notice::deliver($request->user(), 'Your two-step authentication settings changed.');

        return $codes ? response()->view('auth.codes', compact('codes')) : to_route('security')->with('status', 'Two-step authentication disabled.');
    }
}
