<?php

namespace App\Identity;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

final class Administration
{
    public function apply(int $actorId, int $targetId, string $action, #[\SensitiveParameter] string $password, #[\SensitiveParameter] string $code, ?Role $role = null): bool
    {
        $key = "operator:$actorId";
        if (RateLimiter::tooManyAttempts($key, 5)) {
            Audit::record('operator.limit', null, false);

            return false;
        }
        RateLimiter::hit($key, 300);

        return DB::transaction(function () use ($actorId, $targetId, $action, $password, $code, $role) {
            $control = DB::table('identity_control')->where('id', 1)->lockForUpdate()->firstOrFail();
            /** @var User|null $actor */
            $actor = User::query()->lockForUpdate()->find($actorId);
            /** @var User|null $target */
            $target = User::query()->lockForUpdate()->find($targetId);
            $bootstrap = $action === 'bootstrap';
            $allowed = $target && $actor && $actor->eligible() && $actor->hasVerifiedEmail() && ! $actor->deletion_requested_at && $actor->matches($password) && Factors::consume($actor, $code);
            if ($allowed && $bootstrap) {
                $allowed = $actorId === $targetId && ! $control->bootstrapped_at && ! User::query()->where('role', Role::Super->value)->exists();
                $role = Role::Super;
            } elseif ($allowed) {
                $allowed = $actorId !== $targetId && ($actor->role === Role::Super || $target->role === Role::Member)
                && match ($action) {
                    'assign' => $actor->role->permits('identity.assign') && $role && ! $target->suspended_at && $target->role !== $role && $target->totp_secret && $target->hasVerifiedEmail() && ! $target->deletion_requested_at,
                    'suspend','reactivate' => $actor->role->permits('identity.suspend') && (bool) $target->suspended_at === ($action === 'reactivate'),
                    default => false,
                };
            }
            if (! $allowed) {
                Audit::record('operator.denied', $target, false, $actor);

                return false;
            }
            if ($target->role === Role::Super && $action !== 'reactivate' && ! User::query()->where('role', Role::Super->value)->where('id', '!=', $targetId)->get()->contains(fn (User $candidate) => $candidate->eligible())) {
                Audit::record('operator.last', $target, false, $actor);

                return false;
            }
            if ($bootstrap) {
                DB::table('identity_control')->where('id', 1)->update(['bootstrapped_at' => now()]);
            }
            if ($bootstrap || $action === 'assign') {
                $target->role = $role;
            } else {
                $target->suspended_at = $action === 'suspend' ? now() : null;
            }
            Sessions::revoke($target, actor: $actor);
            Audit::record('operator.'.$action.'.'.$target->role->value, $target, true, $actor);

            return true;
        });
    }
}
