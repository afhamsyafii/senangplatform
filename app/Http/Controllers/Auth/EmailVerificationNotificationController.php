<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Identity\Notice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return to_route('dashboard');
        }

        $request->user()->sendEmailVerificationNotification();

        return to_route('verification.notice')->with('status', Notice::available() ? 'Verification requested. Check the test inbox.' : 'Email verification is currently unavailable.');
    }
}
