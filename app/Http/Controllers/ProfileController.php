<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.account', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $staged = $request->file('profile_image')?->store('profile_images', 'public');
        if ($staged === false) {
            throw ValidationException::withMessages(['profile_image' => __('Image could not be stored.')]);
        }

        try {
            $previous = DB::transaction(function () use ($request, $user, $staged) {
                $profile = User::query()->lockForUpdate()->findOrFail($user->id);
                abort_if($profile->email !== $user->email, 409);
                $previous = $profile->file_path;
                $profile->fill($request->safe()->only(['name', 'email']));
                if ($profile->isDirty('email')) {
                    $profile->email_verified_at = null;
                    $profile->setRememberToken(Str::random(60));
                    DB::table('password_reset_tokens')->whereIn('email', [$user->email, $profile->email])->delete();
                }
                if ($staged) {
                    $profile->file_path = $staged;
                }
                if (! $profile->save()) {
                    throw ValidationException::withMessages(['name' => __('Profile could not be saved.')]);
                }

                return $previous;
            });
        } catch (\Throwable $error) {
            $this->removeUnusedImage($staged);
            throw $error;
        }

        if ($staged) {
            $this->removeUnusedImage($previous);
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    private function removeUnusedImage(?string $path): void
    {
        if (! $path || ! preg_match('~^profile_images/[A-Za-z0-9_-]+\.(?:jpg|jpeg|png|webp)$~iD', $path)) {
            return;
        }
        try {
            if (! User::query()->where('file_path', $path)->exists() && ! Storage::disk('public')->delete($path)) {
                logger()->warning('Profile image cleanup pending');
            }
        } catch (\Throwable) {
            // Never remove a file when its ownership cannot be confirmed.
            logger()->warning('Profile image cleanup unavailable');
        }
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user) {
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            if (! $user->delete()) {
                abort(409);
            }
        });
        Auth::logoutCurrentDevice();
        $this->removeUnusedImage($user->file_path);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
