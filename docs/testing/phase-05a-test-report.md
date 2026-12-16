# Phase 05A verification

Local checks used disposable databases, synthetic identities and loopback services. Final exits below were zero. No applicable suite was skipped. See the [closeout](../implementation/phase-05a-closeout-report.md) and [draft PR](https://github.com/afhamsyafii/senangplatform/pull/5) for the reviewed revision and final remote run.

## Engineering

|Commands|Environment and results|Exit|
|---|---|---|
|php /tmp/composer.phar validate --strict, check-platform-reqs, install --no-interaction --prefer-dist --no-progress, audit|Composer 2.11.4, PHP 8.4.27. Locked install passed and no advisories reported.|0|
|npm ci, npm run build, npm audit|Node 24.22.3, npm 11.19.1, Vite 7.3.8. Build passed, zero reported vulnerabilities. npm warned about install script approval for Font Awesome and esbuild. No approval changes.|0|
|vendor/bin/pint --cache-file=/tmp/clean05a4 --test --diff=origin/main|Pint 1.32.4 with fresh cache after formatting.|0|
|vendor/bin/phpstan analyse --memory-limit=512M --no-progress|PHPStan 2.4.0, configured level 5, no errors.|0|
|bash tests/framework-migrations.sh, php artisan route:list|Laravel 13.46.0 rollback and reapply. 123 routes with no new audit reader.|0|
|php artisan test|Pest 4.4.3, 190 tests and 1,654 assertions in 43.96 seconds. Includes 39 MarketplaceTest cases, also run separately with 328 assertions.|0|
|/tmp/actionlint|1.7.12, workflows unchanged.|0|

Gitleaks 8.30.1 final history check uses `/tmp/gitleaks git --log-opts=--all --redact --report-path=/tmp/scan05a.json .`. Final commit and scan result are recorded on PR #5 to avoid changing the scanned commit.

MarketplaceTest retains the original suite including simulated launch_events and identity_events write failures. Each suppresses Location and leaves no launch history. New tests cover six member views after tampering, a 14-product fixture with 13 trusted matches across pages of 12 and 1, exact audit column and value checks after clearing, unknown IDs, denied audit access and refusal outside testing with configuration enabled.

## Database and concurrency

|Command|Version|Database checks|Additional public HTTP|Exit|
|---|---|---:|---:|---:|
|bash tests/Database/verify.sh sqlite|3.46.1|135|Outside strict suite|0|
|bash tests/Database/verify.sh mysql:8.4|8.4.13|135|31|0|
|bash tests/Database/verify.sh mariadb:11.4|11.4.14|135|31|0|

405 includes the original 360 and 15 additions per engine. The 62 strict public requests are separate. Each engine retains the [12 marketplace races](phase-05-test-report.md#database-verification), including concurrent saves, immutable proposals, stale edits, double approvals, two redirects, clear before launch, grant revocation, suspension, unpublication and review revocation. All 36 are included in 405. Existing identity and Hub preference workers also passed. Explicit barriers exercise specific interleavings without proving every schedule.

The populated upgrade preserves old audit rows with null context. Rollback, reapply and composite ownership checks passed. tests/Database/reviewed-metadata.php tests the gate-off projection, wrong owner, changed provider, access, malformed proposal, seal, slug, in-memory key, decision digest and pending status. Each mutation checks options, filtered selection and unknown fallback. tests/Database/marketplace.php also checks revoked metadata, surviving context for three successful decisions across clear, unpublication and revocation denials and unrelated identity rows. Mixed-page HTTP assertions ran on Pest SQLite.

## Browser verification

Python Playwright 1.62.0 ran each of `python tests/Browser/hub.py ENGINE`, `python tests/Browser/identity.py ENGINE` and `python tests/Browser/public.py ENGINE`. The Browser plugin was unavailable. SHOTS pointed to temporary directories. Chromium used BROWSER_PATH=/usr/bin/chromium and AXE_PATH=/tmp/a11y/node_modules/axe-core/axe.min.js. Firefox required process namespace access.

|ENGINE|Hub exit|Identity exit|Public exit|
|---|---:|---:|---:|
|chromium 156.0.8078.79|0|0|0|
|firefox 153.0|0|0|1 then 0|
|webkit 26.5|0|0|0|

Firefox reported one localhost /platforms/demo request error at 1440 during concurrent verification. The log did not distinguish HTTP from transport failure. An isolated unchanged public rerun passed every width. No error was exempted. Inspection of the first Hub captures revealed inherited public section padding. The final build scopes the correction to overview collections. All three Hub suites passed again after this adjustment.

Test widths were 320, 375, 768, 1024 and 1440 CSS pixels. Drawer checks use the three narrow widths and the receipt uses 375 and 1440. [47 Chromium screenshots](phase-05a-screenshots/) show real rendered synthetic states. Assertions cover focus and keyboard navigation, drawer isolation and return, images, horizontal overflow, private responses, CSP, metadata loss, filters, lists, detail, clearing and redirect. Chromium axe-core 4.14.1 reported no violations in sampled A/AA checks through WCAG 2.2. This is automated smoke coverage. Physical devices, screen readers and formal certification remain outside it.

Only isolated testing uses the local self-signed HTTPS fixture. No real external service was exercised. WebKit checks the resulting document and a separate no-follow POST for 303 and Location because redirected navigation can interrupt the original frame. Chromium and Firefox inspect the redirect directly. See the [fixture boundary](phase-05-test-report.md#browser-verification).
