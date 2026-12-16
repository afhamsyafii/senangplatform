# Phase 03A verification record

The reviewed head was bf78c7e5cf147d987fbd4b49b7b6d048319f314e. The final local application and test revision was fc5d986d4a8bf196995a2b0feb7988089c50394b. The subsequent evidence commit contains documentation and captures. [Draft PR #3](https://github.com/afhamsyafii/senangplatform/pull/3) records its SHA and the GitHub checkout SHA separately. All accounts, staff, inboxes and data targets were synthetic.

## Engineering

PHP 8.4.27, Laravel 13.46.0, Composer 2.11.4, Node 24.22.3 and npm 11.19.1. Each command below exited 0 on the final run. The locked install and production build used the same final lock and frontend assets before the last SQLite index and form-token commit. The application, database and browser suites ran after that commit.

|Command|Result|
|---|---|
|composer validate --strict, composer check-platform-reqs|Valid and supported|
|composer install --no-interaction --prefer-dist --no-progress, npm ci, npm run build|Lock installed, clean frontend dependencies and production build passed|
|vendor/bin/pint --test --diff=origin/main|Passed after formatting|
|vendor/bin/phpstan analyse --memory-limit=512M --no-progress|No errors, includes new middleware and reservation service|
|bash tests/framework-migrations.sh|Apply, disposable rollback and full application passed|
|php artisan test|129 passed, 1,063 assertions, zero skipped. Retained 119 baseline cases and added 10 in IdentityCloseoutTest. The 134 additional assertions include changed registration and email contracts.|
|composer audit, npm audit|Zero reported vulnerabilities after remediation|
|php artisan route:list|104 routes, one additional protected POST|
|actionlint 1.7.12|Passed, no workflow edits|

The initial Composer audit exited 1 for vlucas/phpdotenv 5.6.3. GHSA-v37r-475v-c294, GHSA-3jfq-76j9-qmgg, GHSA-cj75-hrg2-rf88 and GHSA-9wq6-fmxc-f5rf cover configuration parsing resource consumption and invalid UTF-8. Composer required graham-campbell/result-type 1.2.0 and phpoption/phpoption 1.10.0 to install phpdotenv 5.8.1. Only these three lock entries changed. No framework, workflow or frontend dependency upgrade.

## Registration observation

Four sequential loopback HTTP submissions from separate cookie jars against a disposable SQLite instance alternated new and duplicate addresses in pairs. Both new requests measured 508 and 504 ms. Duplicate requests measured 531 and 553 ms. Each returned HTTP 302 to the same login URL with identical 358-byte bodies and XSRF-TOKEN and laravel-session cookies. Each subsequent profile request redirected to login. The automated comparison also covers cookie flags, flash status, unchanged stored fields and a suspended privileged duplicate. Random cookie values differ as expected. This small sample does not demonstrate statistically equivalent timing. The implementation retains a 350 ms minimum processing time and hashes both paths.

## Database and concurrency

Run only `bash tests/Database/verify.sh ENGINE`. The wrapper enforces a fresh isolated target and checks a completion marker. Tests retain the archived migration ledger, complete rollback, reapplication, populated upgrade, original-column snapshots, collision preflight, FK and uniqueness checks. Original migrations remain unchanged.

|ENGINE|Version|Baseline|Additional|Total|Strict public HTTP|Exit|
|---|---|---:|---:|---:|---:|---:|
|sqlite|3.46.1|77|13|90|Separate Pest suite|0|
|mysql:8.4|8.4.13|77|13|90|31|0|
|mariadb:11.4|11.4.14|77|13|90|31|0|

270 integrity checks include 51 concurrency scenarios. The separate 62 strict public kernel checks passed. Each engine retained six baseline races and added eleven concurrent scenarios plus a subsequent revoked-session request and a grant index check. Original registration workers now verify equal guest redirects and identify the single winning insertion from the Registered event. Original reset workers exercise the HTTP kernel. The original recovery, TOTP, grant and bootstrap workers use services or database predicates.

|Per engine|Budget|Submitted|Reserved|Refused|Final state|
|---|---|---:|---:|---:|---|
|HTTP primary, canonical address with casing variation|5 per 60 s|7|5|2|No grants|
|HTTP challenge, same pending identity|5 per 300 s|7|5|2|No grants|
|Private operator service, same actor|5 per 300 s|7|5|2|No suspension|

Each group used distinct PHP processes and database connections synchronised before submission. HTTP workers had independent encrypted database sessions and varied request origins. Accepted reservations are measured by credential-denial events, refusals by limit events. All credentials in those three groups were deliberately invalid. Operator verification exercises the service behind the terminal guard. No real CLI provisioning occurred.

Additional HTTP pairs verified one grant for each simultaneous TOTP and recovery redemption, one email replacement commit, and unique ownership when signup competed with email replacement. For in-flight tests a worker paused after its first transaction committed. Another session or operator changed role, suspended the account or revoked the grant. The profile writes failed with 403, suspended login failed generically, and subsequent revoked access redirected to login. Opposing operator suspensions preserved one effective super administrator. Already completed responses cannot be recalled.

Early harness runs caught a session bootstrap readiness issue and an incorrect expected redirect for revocation. The worker now stages an independent session, the assertion checks the security redirect and the blocked update, and the full wrappers passed. SQLite initially scanned identity_sessions and sorted via a temporary B-tree. Final EXPLAIN shows SEARCH using active_grants on user_id, version and seen. Both InnoDB engines used identity_sessions_user_id_foreign. No staging throughput or outage simulation was undertaken.

## Browser evidence

Playwright 1.62.0 ran `python tests/Browser/public.py ENGINE` and `python tests/Browser/identity.py ENGINE` after the build. Both suites exited 0 for each engine at 320, 375, 768, 1024 and 1440 CSS pixels.

|ENGINE|Version|Public|Identity|
|---|---|---|---|
|chromium|156.0.8078.79|PASS|PASS|
|firefox|153.0|PASS|PASS|
|webkit|26.5|PASS|PASS|

Chromium used the local executable and AXE_PATH. Firefox required a runner that allows browser process namespaces. The public suite checks disabled signup, login and catalogue regression. The synthetic suite covers 19 states including neutral acknowledgement, verification, confirmation preview and POST, another session losing access, setup, lost-device notice, password reset, challenge, deletion request, cancellation and denial. Checks included overflow, missing images, failed requests, CSP and keyboard focus. Chromium axe smoke found no reported violations. No physical device or manual screen-reader certification.

[20 updated Chromium screenshots](phase-03a-screenshots/) show ten states at 375 and 1440 px. No reset-token screen, setup key, recovery code or browser URL bar was captured. The test inbox lives only in a temporary directory. Production delivery, legal content, proxy logging, alerting, backup restore and production infrastructure remain outside these results.
