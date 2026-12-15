# Local verification • 15 December 2026 UTC

Debian 13, PHP 8.4.27, Composer 2.11.4 (official GitHub release digest verified), Node 24.22.3, npm 11, Laravel 12.77, SQLite. All data generated locally. Final sequential run exited 0 with the following commands, each exit 0 unless qualified.

|Command|Observed result|
|---|---|
|composer validate --strict and composer install --no-interaction --prefer-dist --no-progress|Valid lock, dependencies installed. Used php /tmp/composer.phar for updated Composer. Original cloud Composer 2.8.12 reported missing security fixes. Replace before reuse.|
|npm ci and npm run build|161 packages, Vite 7.3.8 built 66 modules. npm warned that esbuild postinstall lacks allowScripts approval. No exception granted.|
|vendor/bin/pint --test --diff=origin/main|Pass, changed PHP only.|
|vendor/bin/phpstan analyse --memory-limit=512M --no-progress|Level 5, no errors on WebBoundary, HomeController and AppServiceProvider. Initial 128M insufficient. Fixed return contract. Legacy code not analysed globally.|
|php artisan route:list|87 routes. No launcher.|
|bash tests/framework-migrations.sh|New temp file. Three framework migrations up, three down, no remaining app tables. All 14 up, migrate:status 14 ran.|
|php artisan test|38 passed, 261 assertions, 0 failed, 0 skipped. Includes original 25 (previously 10 failures) and 13 foundation cases with synthetic records.|
|composer audit and npm audit|No reported advisories after lock refresh. Scope excludes CDN and checked-in assets.|
|actionlint 1.7.12|Workflow syntax passed. PR-only CI, contents read, no deployment. Remote result tracked on draft separately.|
|Chromium 156.0.8078.79 via Python Playwright|Browser plugin unavailable. Actual local root with built assets at 320, 375, 768, 1024 and 1440 CSS px, height 850. document scrollWidth equalled viewport width, zero failed requests, HTTP errors, page or console errors. Tab focused skip, Enter moved focus to main, Shift+Tab focused sign in. [Screenshots](screenshots/).|

FoundationTest exercises empty and populated catalogue, contact rendering, inactive video hiding, no visit writes, health, header and error paths, blocked admin including POST and route middleware inventory, no launch redirect, Host and proxy rejection, TLS and absent key, generic exceptions, real 419, seed safety and unique email. UI scope is empty state only. No WCAG certification, assistive technology, performance, other browser, live CAPTCHA, mail, full CMS, privileged MFA, SSO or production tests.

## Exceptions and risks

Separate exploratory **full legacy** php artisan migrate:rollback on disposable SQLite exited 1. After dropping pages, dropping menu_items referenced missing main.pages. Never retry on shared data. Static inspection also finds solutions.down drops only solution_content, and solution_videos references video_categories before creation. menu_items references pages before creation too. Expect compatibility problems on strict MySQL. Keep migration identities unchanged. Obtain actual ledger, repair via independently reviewed baseline/forward migration plan and rehearse restore on target engine. MySQL/MariaDB binaries and PHP driver unavailable. No production-equivalent claim.

Initial composer audit exit 1 identified guzzlehttp/guzzle, guzzlehttp/psr7, laravel/framework (including critical), laravel/pint, league/commonmark, league/flysystem, nesbot/carbon, symfony/http-foundation, http-kernel, mailer, mime, polyfill-intl-idn, routing and yaml. Updated affected packages and necessary dependencies within constraints using minimal changes. Initial npm audit exit 1 reported 14 affected packages (2 critical, 8 high, 3 moderate, 1 low): axios, baseline-browser-mapping, browserslist, concurrently, esbuild, follow-redirects, form-data, nanoid, picomatch, postcss, postcss-selector-parser, shell-quote, source-map-js and vite. Used npm audit fix --package-lock-only --ignore-scripts without force, then clean install. Keep remaining legacy HTML, destination, account and asset reviews as release gates.
