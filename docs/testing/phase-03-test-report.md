# Phase 03 verification

Development source at 59a9996 on feature/phase-03-central-authentication. Baseline a3d04c1a590585f9d795bd84fafc4d786b542d0d. PHP 8.4.27, Laravel 13.46.0, Composer 2.11.4, Node 24.22.3 and npm 11.19.1. All accounts and factors were synthetic. No production connections, real staff or real emails.

|Local command|Observed result|
|---|---|
|composer validate --strict, composer check-platform-reqs, composer install --no-interaction --prefer-dist --no-progress|Valid, platform satisfied, lock installed|
|npm ci, npm run build|Clean dependency install and Vite production build passed|
|vendor/bin/pint --test --diff=origin/main|Passed after a second formatting pass|
|vendor/bin/phpstan analyse --memory-limit=512M --no-progress|No errors at level 5, including new identity services, permissions, model, controllers and middleware|
|bash tests/framework-migrations.sh|Isolated SQLite framework apply, rollback, full apply and ledger passed|
|php artisan test|119 passed, 929 assertions, zero skipped or failed. Includes the 101 baseline cases adapted for changed policy and 18 new identity cases|
|composer audit, npm audit|No reported vulnerabilities|
|php artisan route:list|103 routes|
|actionlint 1.7.12|Passed. No workflow changes|
|git diff origin/main --check, gitleaks git --log-opts=--all --redact|Pre-push gates. See draft PR for final scan and exact remote run metadata.|

## Database evidence

Use only `bash tests/Database/verify.sh ENGINE`. Never run child programs against an existing database. Generated key, database, configuration cache and private worker inputs isolate each run. Final wrapper checks an explicit completion marker as well as process status.

|Argument|Server version|Original checks|New identity checks|Strict public kernel HTTP|
|---|---|---:|---:|---:|
|sqlite|3.46.1|63|14|Public regression in Pest|
|mysql:8.4|8.4.13|63|14|31|
|mariadb:11.4|11.4.14|63|14|31|
|Total||189|42|62|

Fresh apply, full disposable rollback and reapply, archived legacy schema, normalisation conflict before DDL, unchanged values for every original column, default member role, unique address and invalid role checks, rollback and FK effects passed. Strict servers use utf8mb4_unicode_ci. Separate synchronised PHP processes with independent connections tested six races per engine. Registration and reset use separate HTTP kernels. Recovery, TOTP, grant deletion and bootstrap use database workers. Exactly one winner per pair in all 18 races. The revocation workers exercise the locked grant deletion predicate. HTTP ownership and stale denial are tested separately. No load-test claim.

## Browser evidence

After build, run `python tests/Browser/identity.py ENGINE` and `python tests/Browser/public.py ENGINE` with Playwright 1.62.0. Set AXE_PATH to local axe.min.js and SHOTS to a private output directory. Chromium used BROWSER_PATH=/usr/bin/chromium. Firefox required a runner allowing content-process namespace creation. Each pair completed with exit status zero.

|Engine|Widths in CSS pixels|Result|
|---|---|---|
|Chromium 156.0.8078.79|320, 375, 768, 1024, 1440|Passed both suites, including Chromium axe smoke|
|Firefox 153.0|320, 375, 768, 1024, 1440|Passed both suites|
|WebKit 26.5|320, 375, 768, 1024, 1440|Passed both suites|

The identity journey checks 17 states at five widths per engine with synthetic terms, in-memory mail, disposable inbox and generated authenticator credentials. It covers validation, verification, denied administration, profile, pending email, a second browser session and live revocation, confirmation, setup, codes, password recovery, challenge using a recovery code, deletion and cancellation. No unexpected CSP events, failed requests, broken images or horizontal overflow. Chromium axe WCAG A/AA tag checks reported no violations on those states and the retained public scans. Keyboard focus smoke passed. The public suite retains no-JS Chromium checks. These are smoke tests. Manual screen reader, physical devices, production mail, trusted proxy, staging load, backup restore and live hosting remain unverified.

[Actual screenshots](phase-03-screenshots/) include 14 states at 375 and 1440 px. The harness excludes key, code and reset-token screens. Screenshots show synthetic development state only.

## Issues resolved during verification

Raw fixtures needed a canonical key on current schemas. SQLite lost a role CHECK during column alteration, so the constrained role now follows the rebuild. The OTP library needs an initial zero counter for timestamp returns. A stale synthetic revocation version, cached guard user, null recovery list, validation list semantics and overlapping CSS class were corrected. Earlier failures were rerun. No baseline cases were skipped. See [completion criteria](../implementation/phase-03-completion-report.md).
