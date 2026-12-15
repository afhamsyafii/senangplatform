# Phase 02 verification • 15 December 2026

Local Linux verification used PHP 8.4.27, Laravel 13.46.0, Composer 2.11.4, Node 24.22.3 and npm 11.19.1. APP_URL was loopback and session encryption enabled for the main suite. No live service credentials, external mail, production storage or personal records used.

## Engineering matrix

All commands below exited 0 in the final local run.

|Command|Evidence|
|---|---|
|composer validate --strict, composer check-platform-reqs, composer install --no-interaction --prefer-dist|Valid and locked, no dependency changes|
|npm ci, npm run build|Vite 7.3.8 transformed 70 modules. npm flagged Font Awesome and esbuild postinstall scripts as unapproved. No added permissions|
|vendor/bin/pint --test --diff=origin/main|Changed PHP passes|
|vendor/bin/phpstan analyse --memory-limit=512M --no-progress|Level 5 including new services, controllers and DiscoveryRequest passes|
|bash tests/framework-migrations.sh|Disposable SQLite passes|
|php artisan test|93 passed, 666 assertions. Zero failed or skipped|
|php artisan route:list|96 routes|
|composer audit, npm audit|Zero package advisories reported. Bundled legacy vendor files remain outside these audits|
|actionlint 1.7.12|Existing single read-only PR job passes lint|

Phase 01B passed 73 tests and 438 assertions. All remain. EditorialTest retains price and sanitisation checks on the new detail surface and verifies homepage safety separately (+6 assertions). PublicDiscoveryTest adds 20 cases and 222 assertions including hidden records, invalid inputs, wildcard search, sort ties, pagination, metadata, errors, publication, SEO and production-mode CSP. Authentication, CAPTCHA and denied staff regressions still run.

## Database matrix

|Command|Engine|Checks|Exit|
|---|---|---|---|
|bash tests/Database/verify.sh sqlite|SQLite 3.46.1|63/63|0|
|bash tests/Database/verify.sh mysql:8.4|MySQL 8.4.13|63/63|0|
|bash tests/Database/verify.sh mariadb:11.4|MariaDB 11.4.14|63/63|0|

189 checks passed. No schema edits. Confirmed 14 historical files and corrected the prior report. The [procedure](../operations/database-compatibility.md) covers fresh installation, full ledger, rollback, reapplication, populated legacy fixtures, constraints, cascades, transaction rollback and value preservation. It does not certify a partial ledger, production drift or all HTTP queries on the strict engines. Pest and browser data used SQLite.

## Browser and accessibility matrix

Browser plugin not available. Used Python Playwright 1.62.0 with built assets, temporary SQLite, synthetic rows, local server, array mail and a mocked YouTube player. Run python tests/Browser/public.py with each engine argument. SHOTS specifies a capture directory. BROWSER_PATH overrides the executable. For axe results set AXE_PATH to the local axe-core 4.14.1 axe.min.js. Firefox used the isolated browser outside the command sandbox due to namespace restrictions.

|Engine|320|375|768|1024|1440|Exit|
|---|---|---|---|---|---|---|
|chromium 156.0.8078.79|PASS|PASS|PASS|PASS|PASS|0|
|firefox 153.0|PASS|PASS|PASS|PASS|PASS|0|
|webkit 26.5|PASS|PASS|PASS|PASS|PASS|0|

Checked empty and populated homepage, mobile open/Escape/focus, directory search and category submission, pagination including a long unbroken title, detail navigation, missing logos, prices, unavailable websites, tutorials and modal focus return, solutions, About, topic selection, FAQ keyboard operation, CMS, invalid contact form, disabled signup, missing pages, login and profile. Chromium also checked home and directory at 900, 1280 and 1920, and no-JS search and both prices at 375. No unexpected HTTP or asset errors, overflow, JS errors or CSP violations in the final runs. Browser responses must include the same script-src restriction as production. HTTPS and secure cookies are exercised separately in Pest.

Axe checked WCAG A/AA tags through 2.2 on home, directory, detail, solutions, About, knowledge, FAQ and contact at 1440. Zero reported violations after correcting tutorial accessible names. Keyboard checks used Playwright. Manual review covered screenshots and layout. A hands-on assistive technology audit, physical devices, long translated content, live CAPTCHA, SMTP and real provider media remain outstanding. No WCAG certification claimed.

Earlier failures exposed a tutorial label mismatch, a filter navigation race in WebKit, a test fixture already containing a visit, and framework view defaults leaking into canonical parameters. Corrected the labels, awaited actual filter URLs, isolated tracking fixtures and restricted canonical parameters. Earlier PHPStan model inference errors were fixed without suppression.

## Local lab observations

Chromium at 1440 × 850, localhost with no network throttling, concurrent browser checks. PerformanceObserver captured early LCP and cumulative non-input layout shifts after font readiness and a 200 ms settle. Home was sampled twice. Values are per-navigation observations, not field percentiles.

|Page|LCP ms|Layout shift sum|
|---|---|---|
|Home|344, 348|0.00089, 0|
|Directory|356|0.00040|
|Detail|408|0.00026|
|Solutions|328|0.00026|
|About|256|0.00194|
|Knowledge|236|0.00060|
|FAQ|240|0.00026|
|Contact|288|0.00026|

Public CSS 3.55 kB gzip, site JS 0.50 kB and tutorials JS 0.32 kB gzip. No INP measurement or Lighthouse score. Validate p75 LCP ≤2.5s, INP ≤200ms and CLS ≤0.1 under agreed conditions with consent before claiming performance compliance.

[26 Chromium screenshots](phase-02-screenshots/) use synthetic content. See the linked draft PR for final SHA, redacted scan and exact remote CI consumption after the consolidated push.
