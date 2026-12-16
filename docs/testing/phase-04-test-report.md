# Phase 04 verification

Development only. The following final local commands exited 0. No applicable suite was skipped. All database and browser fixtures were disposable. No live email, production traffic or real accounts.

## Engineering

|Command|Tool and result|
|---|---|
|composer validate --strict, composer check-platform-reqs, composer install --no-interaction --prefer-dist --no-progress|Composer 2.11.4 through PHP CLI 8.4.27, locked dependencies installed|
|npm ci, npm run build|Node 24.22.3, npm 11.19.1, Vite 7.3.8 production assets built locally|
|vendor/bin/pint --test --diff=origin/main|Pint 1.32.4 clean after formatting|
|vendor/bin/phpstan analyse --memory-limit=512M --no-progress|PHPStan 2.4.0 configured level 5, no errors|
|bash tests/framework-migrations.sh|Framework rollback, full reapply and status passed|
|php artisan test|Pest 4.4.3, 151 passed with 1,324 assertions in 28.57 seconds|
|composer audit, npm audit|No reported advisories or vulnerabilities|
|actionlint|1.7.12, workflow unchanged|
|php artisan route:list|Laravel 13.46.0, 114 routes including 10 Hub routes|

The 129 applicable baseline tests passed with 1,064 assertions after updating authenticated links, copy and guest redirects. HubTest adds 22 cases covering valid and refused identities, intended routes, private responses, optional edits, owner isolation, CSRF, throttling, catalogue filters and rendering. A malformed encoded slash initially failed the new redirect expectation. Routing correctly returned 404. The corrected case checks both 404 and a separately seeded unsafe continuation. Redacted history scan and remote CI identifiers are recorded on the draft PR to bind them to the final commit.

## Database verification

Run bash tests/Database/verify.sh with one argument per row. The wrapper creates disposable targets and checks completion even when a console error exits successfully.

|Argument|Version|Integrity and concurrency|Separate public HTTP|Exit|
|---|---|---:|---:|---:|
|sqlite|3.46.1|101|Outside strict suite|0|
|mysql:8.4|8.4.13|101|31|0|
|mariadb:11.4|11.4.14|101|31|0|

303 checks include all 270 existing checks and 51 existing identity concurrency scenarios. The 62 strict public HTTP checks are additional. Fresh install, full disposable rollback, reapplication, legacy upgrade and original value comparison passed. Each engine adds eleven checks. Independent kernel processes submit two first saves, verify coherent ownership, exercise unique and foreign keys, reject foreign IDs and invalid interests, and revoke a grant after budget reservation before a write. Further checks cover deduplication and isolated edits, sorting, literal percent, underscore and backslash search with category, description search, hidden detail denial and visible detail without the unapproved URL.

## Browsers

After building, run python tests/Browser/public.py, python tests/Browser/identity.py and python tests/Browser/hub.py separately with chromium, firefox and webkit. Playwright 1.62.0 used Chromium 156.0.8078.79, Firefox 153.0 and WebKit 26.5. All nine combinations exited 0. Chromium used BROWSER_PATH=/usr/bin/chromium and AXE_PATH pointing at local axe-core 4.14.1 axe.min.js. Firefox required permission for process namespaces. SHOTS selects the capture directory.

Hub flows covered 320, 375, 768, 1024 and 1440 CSS px at 900 px height with reduced motion requested. The drawer runs at the three narrow widths. Skip-link focus, drawer Escape and focus return, menus, setup, clear and save, filtered details, discovery, identity links, administrative denial, POST logout and revoked grant rejection passed. No unexpected CSP events, failed resources, broken images or document overflow were reported in the final Hub runs.

The first fixture hash used a different algorithm from the configured driver. Passing a random synthetic password on stdin to the model cast resolved setup. Chromium axe found an account summary text mismatch. Using native summary content resolved it. No violations were reported on final 375 and 1440 Hub captures and the open 375 drawer with WCAG A/AA tags through 2.2. These checks include automated contrast checks and limited keyboard smoke coverage. Manual screen-reader, physical device, field performance, load and formal accessibility evaluation remain outstanding.

[Actual Chromium captures](phase-04-screenshots/) use synthetic fixtures, with the desktop sidebar visible on the overview and the compact drawer captured separately.

## CI correction

[Initial run 49690203472](https://github.com/afhamsyafii/senangplatform/actions/runs/49690203472) failed Pint with exit 1. Later checks were skipped on that run. A local cache masked one missing argument space in tests/Database/transitions.php. Reproduced and formatted with a new cache file, then passed vendor/bin/pint --cache-file=/tmp/clean4b --test --diff=origin/main with a second fresh cache. No test logic changed. The PR records the subsequent automatic run.
