# Authentication threat model

|Threat|Controls and verification|
|---|---|
|Credential guessing and enumeration|Generic login failures, dummy Argon2id work for absent users, canonical identity and IP throttles. Uniform recovery text with 350 ms minimum request processing. Legacy costs, infrastructure delays and signup success can still reveal differences.|
|Host poisoning, CSRF and redirect abuse|WebBoundary trusted hosts, secure production cookies, framework CSRF, no-referrer, same-origin scripts on account pages, exact route allowlist. Keep application origin and trusted proxy settings under change control.|
|Stolen proof or repeated use|Lock the account through token consumption, advance OTP period, remove recovery digest, invalidate version and sessions on credential change. SQLite uses immediate write transactions. Signed links require matching owner.|
|Stale privilege or horizontal access|Fresh eligibility, grant, MFA and owner checks. Session updates never upsert. Recheck under lock before sensitive writes. Operator singleton serialises role transitions. Legacy gate stays closed.|
|Mass assignment and stored input|Only explicit fields reach models. Escape views. Retain image type, extension, dimensions, size, staged replacement and shared-file cleanup checks. Existing public image storage is unsuitable for confidential images.|
|Disclosure through telemetry|Audit allowlist stores IDs and fixed event values. Password, OTP and token inputs excluded from flash. Local array mail only. No QR service or analytics. No-store on account pages.|
|Availability and key custody|Argon and write locks consume resources. Benchmark real infrastructure, provide a shared throttle store, monitor failures and test encrypted backup recovery before release.|

The development browser exercises use generated data and a disposable private inbox. No external provider, live delivery, network perimeter, screen reader certification, penetration assessment or production timing guarantee. Review reverse proxy and application exception logs for URL and SQL binding redaction before any live use. A compromised app key, mailbox or private console remains a high-impact incident.
