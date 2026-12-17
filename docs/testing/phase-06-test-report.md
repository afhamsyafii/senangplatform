# Phase 06 verification

Development checks used synthetic identities, disposable databases and a loopback-only HTTPS destination. No live service, production account, real mapping, email or key rotation was involved. See the [technical report](../implementation/phase-06-completion-report.md) and draft PR delivery record for the final Git and remote evidence.

## Engineering commands

The local shell used PHP 8.4.27 with Laravel 13.46.0, Composer 2.11.4 invoked as php /tmp/composer.phar, Node 24.22.3 and npm 11.19.1. Final verification used the patched lock at 063ca10. All applicable suites ran.

|Commands|Final local observation|Exit|
|---|---|---:|
|composer validate --strict, composer check-platform-reqs, composer install --no-interaction --prefer-dist --no-progress|Valid manifest and platform, locked dependencies installed|0|
|npm ci, npm run build|Vite 7.3.8 built assets. npm warned about install-script approvals for Font Awesome and esbuild. No permission changes.|0|
|vendor/bin/pint --cache-file=/tmp/cleanphase06patch --test --diff=origin/main|Pint 1.32.4, fresh cache. Use a new file when repeating.|0|
|vendor/bin/phpstan analyse --memory-limit=512M --no-progress|PHPStan 2.4.0 configured level 5, no errors|0|
|bash tests/framework-migrations.sh|Framework migration rollback and reapplication passed|0|
|php artisan test|Pest 4.4.3, 213 passed with 1,873 assertions in 92.99 s. No skips.|0|
|composer audit, npm audit|No reported advisories after remediation|0|
|/tmp/actionlint|1.7.12 passed, workflows unchanged|0|
|php artisan route:list|128 routes including five recommendation endpoints|0|

Gitleaks 8.30.1 uses `/tmp/gitleaks git --log-opts=--all --redact --report-path=/tmp/scan06.json .` after committing evidence. The draft delivery record reports that scan and the remote run on the published SHA.

## Corrections and limitations

Early PHPStan analysis identified 12 query and model type errors. Separate the staff lock and lookup, use a base query for lightweight candidates and assign model attributes explicitly. Review also caught a false empty catalogue message when the recommendation preview consumed the discovery pool. The dedicated regression verifies this case. The former future-release assertion now expects the implemented management link. No prior workflow or applicable regression was removed.

The first full Pest run passed but composer audit exited 1 with 31 advisories across eight inherited packages. A patch-only dry run could not resolve Guzzle 7.18.0. The first constrained resolution exited 2 because Guzzle 7.19.1 requires PSR-7 2.13.8. The following successful update used only the affected packages and that dependency. No suppression or framework change. Repeated locked install, engineering checks, database and browser suites after updating.

```sh
php /tmp/composer.phar update guzzlehttp/guzzle:7.19.1 symfony/error-handler:7.4.27 symfony/html-sanitizer:7.4.27 symfony/http-foundation:7.4.27 symfony/http-kernel:7.4.27 symfony/mailer:7.4.27 symfony/mime:7.4.27 symfony/routing:7.4.27 guzzlehttp/psr7:2.13.8 --minimal-changes --no-interaction --prefer-dist --no-progress
```

The final run of RecommendationsTest measured six SQL reads and 6.72 ms for 123 mapped synthetic candidates on SQLite including rule and preference resolution, two candidate batches, hydration and presentation. It asserts at most seven queries, the first 12 IDs and a dashboard cap of three. This single observation excludes HTTP rendering, any live infrastructure and staging load. The pending performance target still requires representative staging measurements.

## Database harness

Only use the guarded wrapper. Never invoke the worker or child PHP scripts directly.

|Command|Version|Database|Separate public HTTP|Exit|
|---|---|---:|---:|---:|
|bash tests/Database/verify.sh sqlite|3.46.1|149|Outside strict suite|0|
|bash tests/Database/verify.sh mysql:8.4|8.4.13|149|31|0|
|bash tests/Database/verify.sh mariadb:11.4|11.4.14|149|31|0|

447 checks include all 405 earlier checks and 14 additions per engine. The 62 public requests are separate. Each engine checks the populated preference upgrade without inferred mappings, duplicate dismissal rejection, missing solution rejection and sorting with case-only ties. Legacy fixture equality, full disposable rollback and reapplication remain covered.

Ten further scenarios per engine use independent processes and connections. All 30 are included in 447 alongside the 36 earlier marketplace scenarios and existing preference and identity races. Do not add repeated runs to these counts.

|Interleaving|Observed invariant|
|---|---|
|Same revision edited twice|One accepted mapping and one stale rejection|
|Two rule proposals|Both pending without changing active version|
|Two activations at one pointer|One accepted, one pending|
|Two identical dismissals|One relationship|
|Dismiss and restore|Both return successfully with a serially possible final state|
|Dismiss and bulk restore|Same bound for the single fixture relationship|
|Session revocation before dismissal|Forbidden with no new row|
|Activation during evaluation|Consistent matching result and subsequent activation. Both versions use approved weights.|
|Unpublication during evaluation|Original read snapshot remains coherent and next read excludes the product|
|Preference clear during evaluation|Original match remains coherent and next read uses featured fallback|

Strict-engine writers signal after committing during a paused read. SQLite IMMEDIATE serialises writes, so the competing worker signals at the start of its attempt to release the reader. These barriers verify specific interleavings and subsequent state. They cannot establish behaviour for every possible scheduler or different isolation levels.

## Browser and accessibility

The Browser plugin was unavailable. Python Playwright 1.62.0 ran the repository harnesses after building assets. Set SHOTS to a private directory, BROWSER_PATH=/usr/bin/chromium and AXE_PATH=/tmp/a11y/node_modules/axe-core/axe.min.js for Chromium. Firefox required process namespace access. The [fixture procedure](phase-05-test-report.md#browser-verification) retains the self-signed loopback responder, isolated test configuration, and WebKit receipt plus no-follow POST verification.

Run `python tests/Browser/hub.py ENGINE`, `python tests/Browser/identity.py ENGINE` and `python tests/Browser/public.py ENGINE` for each engine.

|Engine|Hub exit|Identity exit|Public exit|
|---|---:|---:|---:|
|chromium 156.0.8078.79|0|0|0|
|firefox 153.0|0|0|0|
|webkit 26.5|0|0|0|

The initial nine suites passed. Hub runs were repeated after activation evidence and empty-state corrections. All nine ran again after dependency remediation. Widths were 320, 375, 768, 1024 and 1440 CSS pixels. Drawer checks cover the three narrow widths and the isolated receipt uses 375 and 1440. [55 Chromium captures](phase-06-screenshots/) include a long name, fallback initials, reasons, current access, a protected synthetic launch, dismissal, opt-out, featured and empty states.

The Hub harness asserts dismissal by Enter, status focus, drawer isolation, Escape, focus return, reduced-motion emulation, document width, image loads, no unexpected CSP errors, private caching, save and restore flows, onboarding and clearing preferences. Chromium axe-core 4.14.1 at 375 and 1440 reported no violations under the sampled WCAG A/AA tags through 2.2. No certification, human screen-reader evaluation, physical device testing, real provider checks or production performance claims.
