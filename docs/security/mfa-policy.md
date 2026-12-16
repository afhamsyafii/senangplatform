# Two-step verification

PragmaRX Google2FA 9.1.0 is a maintained standalone PHP TOTP implementation installed through Composer on PHP 8.4. It requires no competing Laravel routes or guard. The locked dependency includes paragonie/constant_time_encoding 3.1.5. A full authentication scaffolding replacement would duplicate the current guard and account screens. Re-evaluate maintenance and advisories with each lock update.

After verification and recent password confirmation, manual setup shows a 32-character base32 key. Use time-based, SHA-1, six digits, 30 seconds. The temporary setup key is encrypted and expires after ten minutes. Confirmation requires password and code. Accept one period of clock drift in either direction and persist only a strictly newer matched counter under the user lock. Use an initial zero counter to obtain the actual period from the library.

Generate ten independent 128-bit recovery values with random_bytes and store only SHA-256 digests. High entropy makes a password KDF unnecessary for these generated values. Display once on issue, invalidate the entire old set on regeneration, consume one atomically on login and notify the owner. Recovery never authorises CLI actions or factor removal. Staff cannot disable MFA. See [lost factors](../operations/account-recovery.md).

## Phase 03A · recovery assurance

Recovery-code login records a boolean in the encrypted session so account pages can explain the fresh authenticator requirement. It does not retain the code. Changing settings, replacing codes and private operator actions require an authenticator proof. Staff cannot disable enrolment. Account and origin budgets apply before challenge verification, with expiry and version checked again inside the account lock. Concurrent HTTP sessions sharing one code or period produce one authenticated grant. A lost device without a working factor requires [private review](../operations/account-recovery.md).
