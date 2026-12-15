# Phase 02A verification

Reviewed head 424b354 passed 93 tests with 666 assertions locally. The amendment passed 101 with 727 assertions, zero failures or skips. Three new contact cases and five new showcase/footer cases retain the original assertions. The [closeout](../implementation/phase-02a-closeout-report.md) links the acceptance evidence.

## Strict-engine HTTP verification

Run from the repository root after the Vite build with PHP 8.4, pdo_mysql, Docker and Git history including 45f5ce4. Use only the wrapper. Do not run either internal PHP script directly.

|Command|Actual version|Existing DB checks|New HTTP requests|Exit|
|---|---|---|---|---|
|bash tests/Database/verify.sh sqlite|3.46.1|63|Pest separately|0|
|bash tests/Database/verify.sh mysql:8.4|8.4.13|63|31|0|
|bash tests/Database/verify.sh mariadb:11.4|11.4.14|63|31|0|

The 189 migration and integrity checks remain distinct from 62 new HTTP requests. Each strict run starts an ephemeral container, binds a random loopback port and uses a random password, isolated key, synthetic fixtures and array session, mail and cache stores. The empty-target guard remains intact. After the legacy preservation checks, tests/Database/public.php issues requests through Laravel's HTTP kernel against the same proven disposable connection. Extra fixture changes run inside a rolled-back transaction. The wrapper removes the container on exit. No live database or external provider is involved.

Both servers reported utf8mb4_unicode_ci with STRICT_TRANS_TABLES and ONLY_FULL_GROUP_BY. Mixed-case ASCII name and overview searches matched. Bound INSTR treated percent and underscore literally. SQLite uses GLOB for slug checks and its built-in LOWER has different non-ASCII semantics. MySQL and MariaDB use REGEXP and collation-sensitive comparisons. Results apply only to the tested configuration. No parity claim for other collations or production data.

|Surface|Assertions on both engines|
|---|---|
|Home, solutions, directory|Active listings only, hidden and malformed records omitted, category and combined searches|
|Ordering|A–Z and Z–A on distinct names, exact ID sequence for 13 equal names split 12 and 1|
|Detail|Published features, price and same-category records, inactive, malformed and reserved slugs return 404|
|Knowledge and legacy videos|Published videos on active parents only, platform and topic filters exclude unrelated lessons|
|CMS and navigation|Published nested link, hidden parent exclusion, inactive and soft-deleted page 404 and footer exclusion|
|Sitemap|Public details, CMS and tutorial URLs present, hidden, reserved and deleted entries excluded|

## Application and browser evidence

- Contact checks exercise a 5,000-character string with an invalid email, a hostile closing textarea and script after simulated CAPTCHA rejection, and array input. Old CAPTCHA tokens are absent. Existing verification, duplicate, failure and notification tests remain. No real mail was sent.
- Homepage fixtures cover zero, three, eight and ten eligible products. Footer tests cover duplicate URLs, distinct same-label pages, nested hidden ancestors, hidden children, empty, header and sidebar groups, unavailable and approved synthetic links and unchanged stored rows.
- Python Playwright 1.62.0 ran tests/Browser/public.py separately for chromium, firefox and webkit. Each exited 0 with synthetic SQLite, built assets, mocked player and reduced motion. Firefox used the same isolated process workaround as Phase 02. Set SHOTS to capture Chromium evidence and AXE_PATH to axe-core 4.14.1 axe.min.js to reproduce the desktop scan.

|Engine|320|375|768|1024|1440|
|---|---|---|---|---|---|
|Chromium 156.0.8078.79|PASS|PASS|PASS|PASS|PASS|
|Firefox 153.0|PASS|PASS|PASS|PASS|PASS|
|WebKit 26.5|PASS|PASS|PASS|PASS|PASS|

Checks include eight cards out of 21 synthetic listings, missing logos, long titles, focus, dialogs, FAQ, navigation, pricing, search, filtering, publication, login, profile, registration denial, no unexpected asset errors, JS errors, CSP events or overflow. At 375 and 1440 all engines submitted an intentionally incomplete form to exercise server validation and confirmed the multiline message survived. Chromium also covered 900, 1280 and 1920 and no-JS search and pricing. Selected axe WCAG A/AA rules on eight desktop surfaces reported no violations. Physical devices, assistive technology, live CAPTCHA and SMTP remain outside these checks.

Compared actual [previous captures](phase-02-screenshots/) with [new Chromium captures](phase-02a-screenshots/). Desktop retains the hero and adds a second aligned four-card row. The footer loses its orphan Main group. At 375 px, the single-column page grows from 5,449 to 6,707 px with four extra listings, more categories and the concept preview. Smaller card gaps keep the content readable. At 1440 px height grows from 3,338 to 3,761 px. These are synthetic examples, not production inventory or real user accounts.

## Engineering checks

Composer 2.11.4 validate --strict, check-platform-reqs, locked install and audit passed on PHP 8.4.27 and Laravel 13.46.0. Node 24.22.3 and npm 11.19.1 ci, run build and audit passed. Vite transformed 70 modules. Public CSS measured 3.73 kB gzip. npm warned about existing Font Awesome and esbuild postinstall permissions. No exceptions added. Both package audits reported zero advisories within lockfile scope.

Changed-file Pint initially flagged spacing in two new test lines. Corrected and reran successfully. Configured level 5 PHPStan, framework migration script, php artisan test, php artisan route:list (96 routes) and actionlint passed. All final checks exited 0. See [PR #2](https://github.com/afhamsyafii/senangplatform/pull/2) for the final redacted scan and automatic job against the pushed SHA.
