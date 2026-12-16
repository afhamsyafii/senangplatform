<?php

namespace App\Http\Controllers\Auth;

use App\Identity\Audit;
use App\Identity\Sessions;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

final class ConfirmablePasswordController
{
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['password' => 'required|string|max:1024']);
        if (! $request->user()->matches($request->input('password'))) {
            Audit::record('reauth', $request->user(), false);
            throw ValidationException::withMessages(['password' => __('auth.password')]);
        }
        $request->session()->put('auth.password_confirmed_at', now()->timestamp);

        return redirect(Sessions::intended($request));
    }
}
