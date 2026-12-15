# Central identity in the modular monolith

Laravel's web guard supplies the single local identity. The public catalogue stays anonymous. The previous Breeze flow lacked the verification contract, directly replaced email and deleted profiles. Password-only authentication and unrestricted intended redirects could not represent the required assurance states. The new controllers use explicit credentials, Laravel validation, the password broker repository, signed links and independent server-side session grants. See [data model](identity-data-model.md) and [operator permissions](../security/roles-permissions-matrix.md).

## Route and permission matrix

Every write uses web CSRF protection. The two signed GET confirmations require the authenticated owner and a valid expiring signature. Routes use separate throttle buckets. All signed-in routes require IdentitySession, including legacy administration.

|Method and path|Minimum assurance and effect|
|---|---|
|GET/POST /register|Guest, synthetic gates. Validate version and acknowledgement. Create ordinary unverified member with acceptance in one transaction.|
|GET/POST /login|Guest. POST checks canonical address, password and eligibility. Optional challenge before guard login.|
|GET/POST /challenge|Guest with five-minute password proof and matching account version. TOTP or unused recovery code.|
|GET/POST /forgot-password, GET /reset-password/{token}, POST /reset-password|Guest. In-memory delivery only. Successful reset grants no session.|
|GET /dashboard, GET /profile|Account holder. Dashboard redirects to profile. Pending deletion permits only profile status, cancellation and sign out.|
|PATCH /profile|Owner. Accept name and validated image. Current password required for email change.|
|GET /profile/email/{id}/{token}|Owner and signed one-time pending-address proof. Rotate sessions and notify previous address.|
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
