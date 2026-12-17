# Senang Platform 2.0

## Phase 06 development review

Verified members can visit /hub/recommendations for suggestions, dismissals, restoration and personalisation controls. The [engine](docs/architecture/recommendation-engine.md) uses explicit interests and industry with approved featured fallback. A fresh database has no product mappings. Use the [synthetic verification guide](docs/testing/phase-06-test-report.md), [private procedure](docs/operations/recommendation-rule-management.md) and [closeout report](docs/implementation/phase-06-completion-report.md). No real product mapping, launch or deployment is authorised.

## Historical Phase 05 development review

Verified members can browse /hub/apps, build /hub/my-apps, mark /hub/favourites and clear /hub/recent. Saving does not confer access. Managed redirects are restricted to isolated synthetic tests. No production or real provider activation. See the [review report](docs/implementation/phase-05-completion-report.md), [registry](docs/architecture/application-registry.md), [approval procedure](docs/security/destination-approval.md), [launcher](docs/architecture/application-launcher.md) and [test instructions](docs/testing/phase-05-test-report.md).

## Historical Phase 04 development review

Senang Hub is available in this development branch to verified members at /hub. Use the [Hub architecture](docs/architecture/hub-architecture.md), [route matrix](docs/security/hub-access-control.md), [verification instructions](docs/testing/phase-04-test-report.md) and [review report](docs/implementation/phase-04-completion-report.md). Build the locked assets before running the disposable browser harness. The harness creates its own synthetic member and catalogue. No shared credentials are needed. Registration, live mail, staff activation, admin, tracking, external access and production remain closed.

## Historical Phase 03 development review

Read the [identity policy](docs/governance/identity-policy.md), [route matrix](docs/architecture/identity-architecture.md), [migration precautions](docs/operations/identity-migration.md) and [test report](docs/testing/phase-03-test-report.md). Use PHP 8.4 with Argon2id, encrypted JSON sessions and an isolated database. Existing sessions require a fresh sign-in. Public registration defaults off. Only the synthetic browser harness enables its test gates with in-memory mail. Real staff, administration, tracking, production and Phase 04 remain closed.

## Historical foundation

Phase 01 extends the Senang public catalogue as one Laravel application. The existing site renders for active solutions. A new database shows a catalogue empty state. Admin access is locked. Personal profiles and existing Breeze routes are separate from the future Hub. No external login, entitlement or launch service exists.

## Phase 01B lifecycle review

Laravel 13.46.0 runs on PHP 8.4 with Pest 4. See the [closeout](docs/implementation/phase-01b-closeout-report.md), [regression results](docs/testing/phase-01b-test-report.md) and [deployment gates](docs/operations/deployment.md). Keep the PR draft until owner review. Production deployment remains prohibited.

## Local development

Use PHP 8.4 CLI with DOM, mbstring, PDO SQLite, fileinfo, XML and standard Laravel extensions, current Composer 2, Node 24 LTS and npm. On the prepared cloud machine first run `source /workspace/php-local/activate` in each Bash shell. Use a patched Composer (2.11.4 tested). From the repository root on a **new local checkout** with no inherited database overrides:

```bash
cp -n .env.example .env
composer install --no-interaction --prefer-dist
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm ci
npm run build
php artisan serve --no-reload --port=8000
```

Keep existing keys and databases intact on subsequent runs. Confirm local APP_URL, SQLite connection and empty DB_URL before migration. Never use the legacy composer setup shortcut on an existing installation. Open the root on port 8000 and check /up for JSON. Rebuild changed assets or run npm run dev alongside PHP. Local mail goes to an array. Contact submission needs separately configured reCAPTCHA and mail. No seeded login. For local queue work run php artisan queue:work with isolated services.

## Before a draft PR

```bash
composer validate --strict
composer audit
npm audit
vendor/bin/pint --test --diff=origin/main
vendor/bin/phpstan analyse --memory-limit=512M --no-progress
bash tests/framework-migrations.sh
php artisan test
php artisan route:list
```

Use Linux for the disposable SQLite script. Build assets before tests. Read [the test report](docs/testing/phase-01a-test-report.md) for scope and the repaired rollback checks. Start with [governance](AGENTS.md), [specification](docs/SRS.md), [architecture](docs/architecture/overview.md), [operations](docs/operations/deployment.md) and [owner review](docs/implementation/phase-01-completion-report.md).

## Phase 01A verification

Read the [remediation report](docs/implementation/phase-01a-remediation-report.md) before considering merge. Public registration is disabled by default. Keep PUBLIC_REGISTRATION=false. Existing login remains available. Admin remains closed. Do not enable tracking or infer any approved website from the database. Only reviewed exact URLs in config/platform.php can enable external links. Contact needs both CAPTCHA settings, CONTACT_RECIPIENT, verified sender and non-log mail transport. Use only synthetic fixtures and mocked services in tests.

Run bash tests/Database/verify.sh with sqlite, mysql:8.4 and mariadb:11.4 individually (Linux, Docker, full history, pdo_mysql for strict engines). For browser tests install Python Playwright and browsers in an isolated environment and run python tests/Browser/public.py with chromium, firefox and webkit separately. BROWSER_PATH can override the executable. See [test evidence](docs/testing/phase-01a-test-report.md). Full disposable rollback now passes. [Production recovery](docs/operations/migration-recovery.md) still requires a reviewed backup and repair plan.

## Phase 02 development

Start with the [owner review package](docs/implementation/phase-02-completion-report.md) and [approval record](docs/governance/decisions/SP2-ODR-001.md). Run the build before serving public pages. Their script policy is enforced locally as well. A blank database intentionally starts empty. Browse /platforms, /solutions and /knowledge-centre. The [route inventory](docs/operations/public-url-mapping.md) covers the remaining paths. Use [isolated tests](docs/testing/phase-02-test-report.md) for populated examples. Never load test data into an existing installation. Phase 03 and deployment require separate approval.
