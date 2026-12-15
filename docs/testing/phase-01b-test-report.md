# Phase 01B regression evidence • 15 December 2026

Local verification on Linux against the [lifecycle amendment](../implementation/phase-01b-closeout-report.md). Isolated fixtures only. No live credentials, production sessions, production data or external mail delivery.

## Engineering checks

|Check|Observed result|
|---|---|
|Composer 2.11.4 validate --strict, install --no-interaction --prefer-dist, check-platform-reqs|PASS with PHP 8.4.27 and the updated lock|
|php artisan test|PASS on Laravel 13 with the original 71 tests and 419 assertions. Final suite passed 73 tests and 438 assertions, including encrypted session configuration|
|php artisan route:list|PASS, 87 routes|
|vendor/bin/pint --test --diff=origin/main|PASS, changed PHP including explicit check of edited files|
|vendor/bin/phpstan analyse --memory-limit=512M --no-progress|PASS, level 5 on the paths in phpstan.neon only|
|bash tests/framework-migrations.sh|PASS, disposable SQLite|
|npm ci and npm run build|PASS on Node 24.22.3 and npm 11.19.1, Vite transformed 68 modules. npm flagged esbuild and Font Awesome postinstall scripts for review. No new permissions granted|
|composer audit and npm audit|PASS, zero reported advisories or vulnerabilities. Manually bundled assets outside lockfiles remain outside this coverage|
|actionlint 1.7.12|PASS, unchanged PR workflow|

Two new FoundationTest cases send tokenless same-site and cross-site POSTs with real CSRF middleware enabled. They check HTTP 419, CSP, anti-framing, referrer policy and MIME sniffing protection. AuthenticationTest also verifies logout clears private state and changes the session ID and CSRF token. Together these account for the 19 additional assertions. All previous cases remain.

## Disposable database matrix

Run each command from the repository root with full history. The strict engines require Docker and pdo_mysql.

|Command|Version|Checks|
|---|---|---|
|bash tests/Database/verify.sh sqlite|3.46.1|63/63|
|bash tests/Database/verify.sh mysql:8.4|8.4.13|63/63|
|bash tests/Database/verify.sh mariadb:11.4|11.4.14|63/63|

All 189 passed. Fresh install, 13-entry ledger, full disposable rollback and reapplication succeeded. The populated legacy fixture from 45f5ce4 preserved every row and value. Checks cover foreign keys, uniqueness, null-on-delete, cascades and transaction rollback. Strict engines build the historical schema in dependency order. See [procedure and limitations](../operations/database-compatibility.md). No migration or connection changes. A partial ledger or drifted schema needs a separate review.

## Browser checks

After the build, run python tests/Browser/public.py separately with chromium, firefox and webkit. Each uses a temporary SQLite database, a generated account and a simulated video player.

|Engine|320|375|768|1024|1440|
|---|---|---|---|---|---|
|Chromium 156.0.8078.79|PASS|PASS|PASS|PASS|PASS|
|Firefox 153.0|PASS|PASS|PASS|PASS|PASS|
|WebKit 26.5|PASS|PASS|PASS|PASS|PASS|

Empty and populated catalogue, price toggle, unapproved destination suppression, custom content, video page, keyboard dialog open and close, contact input, login form, authenticated profile, disabled registration and missing page behaved as expected. Login submitted once per engine. No unexpected HTTP errors, failed assets, broken images, JS errors, CSP events or horizontal overflow observed. All 14 Chromium captures matched the Phase 01A dimensions. Seven were byte-identical. The catalogue, video and dialog captures differed at pixel level. Side-by-side 320 and 1440 catalogue review showed no visible layout regression.

Local browser checks use the local header policy. Pest exercises the stricter public script policy in simulated production. External playback, CAPTCHA, SMTP, actual TLS termination, host compatibility and a full accessibility audit remain outside the smoke tests.

## CI accounting

One consolidated feature push planned after local checks. The [draft PR](https://github.com/afhamsyafii/senangplatform/pull/1) records the resulting run, job count and conclusion against the final SHA. No manual dispatch or rerun requested.
