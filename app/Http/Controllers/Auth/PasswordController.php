<?php

namespace App\Http\Controllers\Auth;

use App\Identity\Audit;
use App\Identity\Factors;
use App\Identity\Notice;
use App\Identity\Sessions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class PasswordController
{
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('updatePassword', ['current_password' => 'required|string|max:1024', 'password' => Factors::rules()]);
        DB::transaction(function () use ($data, $request) {
            $user = Sessions::locked($request);
            if (! $user->matches($data['current_password'])) {
                throw ValidationException::withMessages(['current_password' => __('auth.password')])->errorBag('updatePassword');
            }
            $user->password = Hash::make($data['password']);
            Sessions::revoke($user, $request);
            Audit::record('password.change', $user);
        });
        Notice::deliver($request->user(), 'Your password was changed.');

        return to_route('profile.edit')->with('status', 'Password updated. Other sessions signed out.');
    }
}
