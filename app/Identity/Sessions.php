<?php

namespace App\Identity;

use App\Models\User;
use App\Services\PublicCatalogue;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class Sessions
{
    public static function login(Request $r, User $u, bool $mfa = false): void
    {
        $r->session()->forget(['challenge', 'setup', 'auth.password_confirmed_at']);
        Auth::login($u, false);
        self::bind($r, $u, $mfa);
        Audit::record('login', $u);
    }

    public static function bind(Request $r, User $u, bool $mfa): void
    {
        $ref = (string) Str::uuid();
        preg_match('~Edg|Firefox|Chrome|Safari~', (string) $r->userAgent(), $match);
        DB::table('identity_sessions')->insert(['reference' => $ref, 'user_id' => $u->id, 'version' => $u->auth_version, 'mfa' => $mfa, 'seen' => now()->timestamp, 'browser' => $match[0] ?? 'Other browser']);
        $r->session()->regenerate(true);
        $r->session()->put('identity_ref', $ref);
    }

    public static function active(User $u): Builder
    {
        return DB::table('identity_sessions')->where('user_id', $u->id)->where('version', $u->auth_version)
            ->when($u->totp_secret !== null, fn ($q) => $q->where('mfa', true))
            ->where('seen', '>', now()->subMinutes($u->role === Role::Member ? 120 : 30)->timestamp);
    }

    public static function expiredFor(int $userId): Builder
    {
        // A conservative cutoff also protects recently demoted users.
        return DB::table('identity_sessions')->where('user_id', $userId)->where('seen', '<=', now()->subMinutes(120)->timestamp);
    }

    public static function valid(Request $r, User $u): bool
    {
        return $u->eligible() && self::active($u)->where('reference', $r->session()->get('identity_ref'))->exists();
    }

    public static function locked(Request $r): User
    {
        /** @var User $u */
        $u = User::query()->lockForUpdate()->where('id', $r->user()->id)->firstOrFail();
        abort_unless(self::valid($r, $u), 403);

        return $u;
    }

    public static function revoke(User $u, ?Request $keep = null, ?User $actor = null): void
    {
        $u->auth_version++;
        $u->setRememberToken(null);
        $u->pending_email = $u->pending_digest = null;
        $u->saveOrFail();
        DB::table('identity_sessions')->where('user_id', $u->id)->delete();
        DB::table('password_reset_tokens')->where('email', $u->email)->delete();
        if ($keep) {
            Auth::setUser($u);
            $keep->session()->forget(['setup', 'auth.password_confirmed_at']);
            self::bind($keep, $u, $u->totp_secret !== null);
        }
        Audit::record('sessions.revoke', $u, true, $actor);
    }

    public static function discard(Request $r): void
    {
        Auth::logoutCurrentDevice();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
    }

    public static function intended(Request $r): string
    {
        $path = $r->session()->pull('url.intended');
        if ($r->user()?->deletion_requested_at) {
            return '/profile';
        }
        foreach (['profile.edit', 'security', 'verification.notice', 'mfa.setup'] as $name) {
            if ($path === route($name)) {
                return route($name, absolute: false);
            }
        }

        if ($r->user()?->hasVerifiedEmail() && is_string($path)) {
            foreach (['overview', 'library', 'favourites', 'recent', 'recommendations', 'apps', 'discover', 'settings', 'preferences', 'onboarding'] as $name) {
                if ($path === route('hub.'.$name)) {
                    return route('hub.'.$name, absolute: false);
                }
            }
            $slug = basename($path);
            if (preg_match('/^[A-Za-z0-9_-]{1,255}$/D', $slug) && $path === route('hub.detail', $slug) && PublicCatalogue::products()->where('slug', $slug)->exists()) {
                return route('hub.detail', $slug, false);
            }
        }

        return '/dashboard';
    }
}
