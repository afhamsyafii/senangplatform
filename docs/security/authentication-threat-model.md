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

## Phase 03A · attempt and disclosure boundaries

For valid registration submissions, both paths hash the new password, run inside a 350 ms minimum timebox, leave the web guard a guest and return the same login redirect and acknowledgement. Only an inserted user gets an acceptance record and verification notification. Unique conflicts preserve the prior row, including suspension and role. Syntax and terms errors remain explicit. The floor is a mitigation. Lock waits, insert cost, scheduler delays and synthetic notification work can exceed it. Measure distributions on staging before activation. Consider a reviewed, durable, asynchronous mailbox continuation if timing remains distinguishable. Never enqueue plaintext passwords.

IdentityBudget reserves by origin for guests or account for authenticated endpoints. Attempts reserves a second canonical identity budget before login, forgot and reset work, and by account ID for challenge and operator checks. Each HMAC bucket has one row in identity_attempts. A conflict-safe upsert, row lock, expiry check and increment run in a short writer transaction. The first reservation starts the window. Successful requests also count. No client can clear another attempt budget. Refusal never moves expiry. Repeated adversarial traffic may still degrade availability across successive windows.

|Action|Limit|
|---|---|
|Registration|5 per origin per minute when synthetic gates are open|
|Login|20 per origin and 5 per canonical address per minute|
|Challenge|15 page requests per origin per minute and 5 submissions per account per five minutes|
|Forgot and reset|Each 5 per origin and 5 per canonical address per minute. Broker resend throttle remains 60 seconds.|
|Password confirmation, password update, MFA mutation, deletion request and cancellation|Separate budgets of 5 per authenticated account per minute|
|Profile update, verification link, resend, replacement POST|Separate budgets of 6 per account per minute|
|Replacement preview|10 per account per minute|
|Private operator|5 per actor per five minutes, shared across operator actions|

The identity counter has no Redis or application-cache dependency. A failed reservation store produces a generic 503 before credential work. Never fall back to local counters. All nodes must share one transactional writer, reliable time and consistent secret material. InnoDB serialises matching rows. SQLite uses immediate transactions and serialises writers, so assess write throughput and pool limits before any hosting decision. Distributed valid traffic can still exhaust Argon memory. Require upstream request limits, trusted origin configuration and capacity testing. No production backend is certified.

The limiter uses domain-separated HMAC-SHA256 with the Laravel application key. Protect the key with restricted secret storage and backups. These digests are pseudonymous security data. Key rotation creates new buckets and resets effective budgets. Coordinate rotation across nodes, preserve decryptability of sessions and MFA material under the key-management plan, and use compensating edge limits. Expired rows are reused on demand. Unique origins can accumulate rows. Review storage, expiry and retention before live rollout. There is no scheduled purge.
