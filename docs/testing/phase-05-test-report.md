# Marketplace verification

Development fixtures only. Commands below exited 0 on final local verification. All applicable suites ran. No live provider, production database, real staff or email system was used. The draft PR carries final Git history scan and remote execution evidence.

## Local engineering

|Checks|Result|
|---|---|
|composer validate --strict, composer check-platform-reqs, composer install --no-interaction --prefer-dist --no-progress|Composer 2.11.4 through PHP 8.4.27 CLI. Locked dependencies installed.|
|npm ci, npm run build|Node 24.22.3, npm 11.19.1, Vite 7.3.8. Local production build passed.|
|vendor/bin/pint --cache-file=/tmp/cleanfinal05b --test --diff=origin/main|Pint 1.32.4 passed with a fresh cache. Use a unique new filename on each review.|
|vendor/bin/phpstan analyse --memory-limit=512M --no-progress|PHPStan 2.4.0 configured level 5. No errors.|
|bash tests/framework-migrations.sh, php artisan route:list|Framework rollback and reapply passed. Laravel 13.46.0 lists 123 routes including 19 Hub endpoints.|
|php artisan test|Pest 4.4.3 passed 186 tests with 1,527 assertions in 44.67 seconds. All 151 existing cases retained plus 35 marketplace cases.|
|composer audit, npm audit, actionlint|No reported vulnerabilities. Workflow lint 1.7.12 passed. No workflow changes.|

MarketplaceTest covers metadata, version decisions, role and TOTP, independence, invalidated content, disabled gates, exact product policy, URL grammar, hidden records, untrusted parameters, desired states, ownership, CSRF, throttling and history. Disposable SQLite triggers reject event and security audit writes separately. Both cases returned an error without a redirect or committed launch row.

## Database verification

Run bash tests/Database/verify.sh with each argument below. Use the supplied wrapper only. It creates isolated targets, runs the application and independent workers, and checks a completion marker.

|Argument|Version|Database checks|Separate strict public HTTP|Exit|
|---|---|---:|---:|---:|
|sqlite|3.46.1|120|Outside strict suite|0|
|mysql:8.4|8.4.13|120|31|0|
|mariadb:11.4|11.4.14|120|31|0|

360 database checks include the 303 baseline and 57 new checks. The 62 strict public HTTP checks are separate. Fresh install, populated historical upgrade, original values, full disposable rollback and reapplication passed on each engine.

The 19 additions per engine include 12 concurrent scenarios. These counts overlap and must not be summed. Independent workers use their own database connections. Member HTTP workers stage separate encrypted sessions. Private decisions use authenticated synthetic staff through the same service as the CLI. Explicit barriers pause after budget reservation before acquiring the account lock.

|Race|Observed invariant on each engine|
|---|---|
|Two saves|One relationship|
|Remove with save, remove with favourite|One coherent serial outcome for each conflict|
|Two proposals|Distinct pending versions|
|Edit pending evidence during review|Stale decision refused after fixture mutation|
|Two independent approvals|One winner and one approval record|
|Two launches|Two committed redirect decisions|
|Clear while launch paused|Prior events removed and subsequent event visible|
|Session revocation, account suspension, unpublication, approval revocation while launch paused|Each blocks the redirect and prevents a new launch event|

Remaining new checks cover relationship uniqueness, explicit activation, provider/access filtering, latest-event grouping, composite ownership of version references, saved category filtering and discovery grouping. Existing identity and preference concurrency checks were retained.

## Browser verification

With built assets and Python Playwright 1.62.0, run python tests/Browser/public.py, python tests/Browser/identity.py and python tests/Browser/hub.py separately with chromium, firefox and webkit. The Browser plugin was unavailable. Chromium used BROWSER_PATH=/usr/bin/chromium and AXE_PATH pointing at axe-core 4.14.1 axe.min.js. Set SHOTS to a private temporary directory. Firefox required namespace access. The Hub harness needs OpenSSL and an isolated temporary SQLite file and config cache.

All nine combinations exited 0. Chromium 156.0.8078.79, Firefox 153.0 and WebKit 26.5 exercised 320, 375, 768, 1024 and 1440 CSS px. The mobile drawer was tested at the three narrow widths. The synthetic receipt was captured at 375 and 1440. [41 real Chromium captures](phase-05-screenshots/) include enabled and unavailable products. Search, both metadata filters, saving, favourite transitions, personal lists, same-tab navigation, grouped history, confirmed clearing, public and account regressions passed.

The temporary browser server uses testing mode, a private cached configuration, synthetic users and a loopback-only TLS responder that accepts one test host and path. It rejects credentials, cookies and referrers. The disposable browser context accepts the self-signed fixture certificate. Separate local-mode Pest requests enforce missing-CSRF rejection. WebKit reports the cross-origin POST as an interrupted frame even after reaching the expected destination. The harness verifies the exact resulting page, then separately checks the POST with redirects disabled for the original 303 and Location. Chromium and Firefox observe the 303 directly.

Skip focus, drawer isolation, reverse Tab, Escape, focus return, reduced motion, document width, images, request failures and CSP were checked. No unexpected failures or axe violations on final captures with WCAG A/AA tags through 2.2. Automated smoke only. Physical devices, screen readers, formal accessibility certification, external authentication, live performance and provider behaviour remain unverified.

## Corrections during verification

The first catalogue query applied the solution qualifier to tutorials. A regression run caught the resulting SQL errors. Restoring the tutorial scope fixed the public and Hub cases. Static analysis also caught ambiguous query builder types. Initial error tests showed framework debug pages could echo input or storage details. The endpoint now returns generic 422, 403 and 503 responses. FoundationTest retains the malicious URL request and verifies 422, no Location, no echo and no history entry now that the endpoint exists.

The initial browser route stub missed redirected traffic. The isolated TLS fixture replaced it. Browser CSP enforcement on redirects required a test-only form-action exception for the exact fixture path. Ordinary CSP remains unchanged. Final full Pest and three-engine runs include the error-response correction. Browser captures precede that final error-only change.
