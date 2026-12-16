# Central identity in the modular monolith

Laravel's web guard supplies the single local identity. The public catalogue stays anonymous. The previous Breeze flow lacked the verification contract, directly replaced email and deleted profiles. Password-only authentication and unrestricted intended redirects could not represent the required assurance states. The new controllers use explicit credentials, Laravel validation, the password broker repository, signed links and independent server-side session grants. See [data model](identity-data-model.md) and [operator permissions](../security/roles-permissions-matrix.md).

## Route and permission matrix

Every write uses web CSRF protection. Signed GET verification proves control of the current mailbox and remains idempotent. The replacement address requires a separate POST with explicit form CSRF, password and the same expiring signed URL. Routes use separate throttle buckets. All signed-in routes require IdentitySession, including legacy administration.

|Method and path|Minimum assurance and effect|
|---|---|
|GET/POST /register|Guest, synthetic gates. Validate version and acknowledgement. Atomically create an unverified member with initial acceptance. Both new and duplicate submissions remain guests and redirect to login.|
|GET/POST /login|Guest. POST checks canonical address, password and eligibility. Optional challenge before guard login.|
|GET/POST /challenge|Guest with five-minute password proof and matching account version. TOTP or unused recovery code.|
|GET/POST /forgot-password, GET /reset-password/{token}, POST /reset-password|Guest. In-memory delivery only. Successful reset grants no session.|
|GET /dashboard, GET /profile|Account holder. Dashboard redirects to profile. Pending deletion permits only profile status, confirmation, cancellation and sign out.|
|PATCH /profile|Owner. Accept name and validated image. Current password required for email change.|
|GET /profile/email/{id}/{token}|Authenticated owner with current assurance, signed proof and matching pending digest. Preview only, no consumption.|
|POST /profile/email/{id}/{token}|Owner with current grant and MFA if enrolled. Require form CSRF and a fresh password. Lock account, recheck signature, digest and uniqueness, consume proof, rotate sessions, clear resets and notify old address.|
|GET /verify-email, POST /email/verification-notification, GET /verify-email/{id}/{hash}|Account notice, throttled resend and signed confirmation.|
|GET/POST /confirm-password, PUT /password|Owner. Password proof with current account state.|
|GET /security|Verified owner only. List active grants.|
|DELETE /security/sessions/{reference}|Verified owner and recent confirmation. An owned UUID or others.|
|GET /security/setup|Verified, recently confirmed, unenrolled owner.|
|POST /security/mfa/{action}|Verified, password and fresh TOTP. Enrol, regenerate or member-only disable.|
|POST/DELETE /profile/deletion|Member with password. Explicit acknowledgement for request. Cancel only while pending.|
|POST /logout|End current grant and rotate CSRF.|
|All /admin/* methods|Deny under access-admin, including verified super administrators.|
|identity:manage|Private development terminal, no HTTP endpoint. See operator matrix.|

No external login, provider credentials, social identity, application launch or Hub implementation. Preserving the existing dashboard redirect keeps old links useful.

## Phase 03A assurance review

All protected groups in routes/web.php and routes/auth.php require auth followed by IdentitySession. It checks eligibility, suspension, ownership, version, MFA, idle deadline and pending deletion. The verified group gates member security functions. Any future protected member route needs those three guards plus exact resource authorisation and recent confirmation for sensitive work. The dashboard remains a profile redirect. No future routes are activated.

The [attempt matrix](../security/authentication-threat-model.md) covers authentication and costly operations. Session revocation uses fresh confirmation and an owner-scoped UUID predicate. Sign out is current-device only. Safe continuation accepts only exact generated account destinations. Credential, code, form token and reset token fields are excluded from old input. Sensitive responses and errors receive no-store, no-referrer, self-only scripts and anti-framing headers. Signed URLs still require access-log filtering. Signed links use the configured trusted origin. Keep debug off outside isolated tests.
