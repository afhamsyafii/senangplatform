<?php

namespace App\Identity;

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

final class Factors
{
    // Call only under the account row lock. Persist the matched period, including clock drift.
    public static function consume(User $u, #[\SensitiveParameter] string $code, bool $recover = false): bool
    {
        if (! $u->totp_secret) {
            return false;
        }
        if (preg_match('/^[0-9]{6}$/D', $code)) {
            $step = (new Google2FA)->verifyKeyNewer($u->totp_secret, $code, $u->last_step ?? 0, 1, intdiv(now()->timestamp, 30));
            if (is_int($step) && $step > ($u->last_step ?? 0)) {
                $u->last_step = $step;
                $u->saveOrFail();

                return true;
            }
        }
        if ($recover && in_array($digest = hash('sha256', $code), $u->recovery ?? [], true)) {
            $u->recovery = array_values(array_diff($u->recovery, [$digest]));
            $u->saveOrFail();
            Audit::record('recovery.used', $u);
            Notice::deliver($u, 'A recovery code was used.');

            return true;
        }

        return false;
    }

    public static function issue(User $u): array
    {
        $codes = array_map(fn () => bin2hex(random_bytes(16)), range(1, 10));
        $u->recovery = array_map(fn ($value) => hash('sha256', $value), $codes);

        return $codes;
    }

    public static function rules(): array
    {
        return ['required', 'string', 'min:15', 'max:1024', 'confirmed', 'not_regex:/\x00/'];
    }
}
