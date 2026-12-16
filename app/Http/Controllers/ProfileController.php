<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Identity\Audit;
use App\Identity\Notice;
use App\Identity\Role;
use App\Identity\Sessions;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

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
                $profile = Sessions::locked($request);
                abort_if($profile->email !== $user->email, 409);
                $previous = $profile->file_path;
                $profile->fill($request->safe()->only(['name']));
                $next = mb_strtolower($request->input('email'));
                if (User::keyFor($profile->email) !== User::keyFor($next)) {
                    if (! Notice::available()) {
                        throw ValidationException::withMessages(['email' => 'Email changes are currently unavailable.']);
                    }
                    abort_unless($profile->matches($request->input('current_password')), 403);
                    if (User::query()->where('email_key', User::keyFor($next))->exists()) {
                        throw ValidationException::withMessages(['email' => 'Address unavailable.']);
                    }
                    $token = Str::random(64);
                    $profile->pending_email = $next;
                    $profile->pending_digest = hash('sha256', $next.'|'.$token);
                    $link = URL::temporarySignedRoute('email.replace', now()->addMinutes(60), ['id' => $profile->id, 'token' => $token]);
                    DB::afterCommit(fn () => Notice::deliver($next, new Notice('Confirm this address within 60 minutes.', $link)));
                    Audit::record('email.request', $profile);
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

        return Redirect::route('profile.edit')->with('status', 'Profile saved. Any new email stays pending until confirmed.');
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

    private function verifyPending(User $user, string $id, string $token): void
    {
        abort_unless((string) $user->id === $id && $user->pending_email && hash_equals((string) $user->pending_digest, hash('sha256', $user->pending_email.'|'.$token)), 403);
    }

    public function confirmation(Request $request, string $id, string $token): View
    {
        $this->verifyPending($request->user(), $id, $token);

        return view('profile.email', ['address' => $request->user()->pending_email]);
    }

    public function replace(Request $request, string $id, string $token): RedirectResponse
    {
        // Require the form token even when the framework accepts same-origin Fetch Metadata.
        $csrf = $request->input('_token');
        abort_unless(is_string($csrf) && hash_equals($request->session()->token(), $csrf), 419);
        $request->validate(['password' => 'required|string|max:1024']);
        try {
            $old = DB::transaction(function () use ($request, $id, $token) {
                $user = Sessions::locked($request);
                $this->verifyPending($user, $id, $token);
                abort_unless($request->hasValidSignature() && $user->matches($request->input('password')), 403);
                abort_if(User::query()->where('email_key', User::keyFor($user->pending_email))->exists(), 409);
                $old = $user->email;
                $user->email = $user->pending_email;
                $user->email_verified_at = now();
                DB::table('password_reset_tokens')->where('email', $old)->delete();
                Sessions::revoke($user, $request);
                Audit::record('email.changed', $user);

                return $old;
            });
        } catch (UniqueConstraintViolationException) {
            abort(409);
        }
        Notice::deliver($old, 'Your sign-in email was changed.');

        return to_route('profile.edit')->with('status', 'Email updated. Other sessions signed out.');
    }

    public function deletion(Request $request): RedirectResponse
    {
        $cancel = $request->routeIs('deletion.cancel');
        $request->validateWithBag('userDeletion', ['password' => 'required|string|max:1024', 'confirmation' => $cancel ? 'nullable' : 'accepted']);
        DB::transaction(function () use ($request, $cancel) {
            $user = Sessions::locked($request);
            abort_unless($user->role === Role::Member && (bool) $user->deletion_requested_at === $cancel, 409);
            if (! $user->matches($request->input('password'))) {
                throw ValidationException::withMessages(['password' => __('auth.password')])->errorBag('userDeletion');
            }
            $user->deletion_requested_at = $cancel ? null : now();
            Sessions::revoke($user, $request);
            Audit::record($cancel ? 'deletion.cancel' : 'deletion.request', $user);
        });
        Notice::deliver($request->user(), 'Your account deletion request status changed.');

        return to_route('profile.edit');
    }
}
