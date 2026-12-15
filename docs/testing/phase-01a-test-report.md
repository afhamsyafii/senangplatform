# Phase 01A local evidence • 15 December 2026 UTC

Debian 13 x86_64, PHP 8.4.27, Composer 2.11.4 via verified /tmp/composer.phar, Node 24.22.3, npm 11.19.1, Vite 7.3.8. The final command sequence ran with APP_URL matching .env.example. Every command below exited 0. No real mail, CAPTCHA requests, account data or provider login.

|Command|Evidence|
|---|---|
|composer validate --strict and composer install --no-interaction --prefer-dist --no-progress|Valid locked dependencies including HTML Sanitizer.|
|npm ci and npm run build|Built assets. npm warned about unapproved Font Awesome attribution and esbuild postinstall scripts. No approval exemption added.|
|vendor/bin/pint --test --diff=origin/main|Changed PHP passed.|
|vendor/bin/phpstan analyse --memory-limit=512M --no-progress|Level 5 on foundation entry points, Support and ContactRequest. No whole-repo claim.|
|bash tests/framework-migrations.sh|Three framework inverses and 14 up.|
|php artisan test|71 passed, 419 assertions, zero failed or skipped. Retains 38 prior cases including explicit opt-in registration and authenticated email change. Adds 13 EditorialTest and 20 RemediationTest cases.|
|composer audit and npm audit|Zero reported advisories. See security review for exclusions.|
|actionlint (1.7.12)|PR-only read-only workflow valid.|
|php artisan route:list|87 routes. Admin middleware verified by FoundationTest.|
|bash tests/Database/verify.sh with sqlite, mysql:8.4 and mariadb:11.4 separately|63 checks per engine. [Evidence and prior-ledger limitations](../operations/database-compatibility.md).|
|gitleaks git --log-opts=--all --redact and gitleaks dir --redact on a tracked export|No detected private credentials. Redacted reports kept outside Git.|
|python tests/Browser/public.py with chromium, firefox and webkit separately|All three passed, Playwright 1.62.0. Chromium 156.0.8078.79, Firefox 153.0, WebKit 26.5.|

Browser plugin unavailable. Used local Playwright, BROWSER_PATH=/usr/bin/chromium for Chromium, verified Debian libraries for WebKit and a sandbox-approved Firefox retry after content process startup failed. Run with a generated local key, built assets and installed browsers. Set SHOTS to an external directory to retain images. Each engine starts its own loopback PHP process and disposable SQLite file.

All five widths 320, 375, 768, 1024 and 1440 at 850 px height checked empty, populated, tutorial list, custom page, contact, disabled registration, missing page, login and signed-in profile. Checked menu destination, product description, price toggle, unavailable product link, form input, keyboard focus-visible, Enter/Escape modal, rendered image dimensions, document width, HTTP errors and page console. The two expected 404 routes are intentional. Zero unexpected browser errors in the final runs. Player response intercepted with synthetic content. No provider playback, live CAPTCHA, SMTP, production TLS edge, screen reader, WCAG certification or load test claimed. [Chromium captures](phase-01a-screenshots/).

During remediation initial checks exposed a missing view variable, file input overflow, missing-logo fallback, two Firefox fixed-width containers, PHPStan return annotations, Pint spacing and a hostname assumption in mocked CAPTCHA replies. Corrected and reran locally. No skipped failures. CI stays one read-only job per PR synchronisation. The three Docker/SQLite runs, browser suite and Gitleaks were local only. See the draft and delivery message for the immutable remote run and commit.
