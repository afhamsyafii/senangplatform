# Change inventory from 7034207

A added, M modified. No deletions.

## Configuration and seed data

- M `.env.example`
- M `.gitignore`
- M `config/app.php`
- A `config/platform.php`
- M `config/session.php`
- M `database/seeders/DatabaseSeeder.php`

## Checks and CI

- A `.github/workflows/foundation.yml`
- A `phpstan.neon`
- M `phpunit.xml`
- A `tests/Feature/FoundationTest.php`
- M `tests/TestCase.php`
- A `tests/framework-migrations.sh`

## Review and documentation

- A `AGENTS.md`
- M `README.md`
- A `docs/adr/README.md`
- A `docs/architecture/data-model.md`
- A `docs/architecture/integration-architecture.md`
- A `docs/architecture/overview.md`
- A `docs/architecture/route-architecture.md`
- A `docs/assessment/application-inventory.md`
- A `docs/assessment/production-website-inventory.md`
- A `docs/assessment/repository-assessment.md`
- A `docs/implementation/phase-01-completion-report.md`
- A `docs/implementation/requirements-traceability.md`
- A `docs/implementation/roadmap.md`
- A `docs/operations/deployment.md`
- A `docs/security/security-baseline.md`
- A `docs/testing/phase-01-test-report.md`
- A `docs/testing/screenshots/home-1024.png`
- A `docs/testing/screenshots/home-1440.png`
- A `docs/testing/screenshots/home-320.png`
- A `docs/testing/screenshots/home-375.png`
- A `docs/testing/screenshots/home-768.png`
- A `docs/implementation/files.md`

## HTTP and application

- M `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
- M `app/Http/Controllers/ContactController.php`
- A `app/Http/Controllers/HomeController.php`
- M `app/Http/Controllers/ProfileController.php`
- M `app/Http/Controllers/SolutionController.php`
- A `app/Http/Middleware/WebBoundary.php`
- M `app/Http/Requests/ProfileUpdateRequest.php`
- M `app/Providers/AppServiceProvider.php`
- M `bootstrap/app.php`
- M `routes/auth.php`
- M `routes/web.php`

## Dependencies

- M `composer.json`
- M `composer.lock`
- M `package-lock.json`

## Interface

- A `resources/css/foundation.css`
- A `resources/views/components/empty-state.blade.php`
- A `resources/views/components/foundation-layout.blade.php`
- M `resources/views/components/front-layout.blade.php`
- M `resources/views/frontend/contact.blade.php`
- A `resources/views/frontend/foundation.blade.php`
- A `resources/views/profile/account.blade.php`
- M `vite.config.js`

## Phase 01A changes against 45f5ce4

The preceding inventory is the original Phase 01 delta. No files removed by this amendment.

### Configuration and dependencies

- M `.env.example`
- M `composer.json`
- M `composer.lock`
- M `config/platform.php`
- M `package-lock.json`
- M `package.json`

### Documentation

- M `AGENTS.md`
- M `README.md`
- M `docs/adr/README.md`
- M `docs/architecture/data-model.md`
- M `docs/architecture/route-architecture.md`
- M `docs/assessment/application-inventory.md`
- A `docs/assessment/owner-decisions.md`
- M `docs/implementation/phase-01-completion-report.md`
- A `docs/implementation/phase-01a-remediation-report.md`
- M `docs/implementation/requirements-traceability.md`
- M `docs/implementation/roadmap.md`
- A `docs/operations/database-compatibility.md`
- M `docs/operations/deployment.md`
- A `docs/operations/migration-recovery.md`
- A `docs/security/phase-01a-security-review.md`
- M `docs/security/security-baseline.md`
- M `docs/implementation/files.md`

### HTTP and security

- M `app/Http/Controllers/Auth/ConfirmablePasswordController.php`
- M `app/Http/Controllers/Auth/NewPasswordController.php`
- M `app/Http/Controllers/Auth/PasswordController.php`
- M `app/Http/Controllers/Auth/PasswordResetLinkController.php`
- M `app/Http/Controllers/Auth/RegisteredUserController.php`
- M `app/Http/Controllers/ContactController.php`
- M `app/Http/Controllers/HomeController.php`
- M `app/Http/Controllers/PageController.php`
- M `app/Http/Controllers/ProfileController.php`
- M `app/Http/Controllers/SolutionController.php`
- M `app/Http/Middleware/WebBoundary.php`
- A `app/Http/Requests/ContactRequest.php`
- M `app/Http/Requests/ProfileUpdateRequest.php`
- A `app/Support/ContactCaptcha.php`
- A `app/Support/Destination.php`
- A `app/Support/EditorialHtml.php`
- M `bootstrap/app.php`
- M `routes/auth.php`
- M `routes/web.php`

### Database

- M `database/migrations/2026_03_11_033101_create_solutions_table.php`
- M `database/migrations/2026_03_16_140039_create_menu_items_table.php`
- M `database/migrations/2026_03_16_140355_create_pages_table.php`
- M `database/migrations/2026_03_19_045647_create_solution_videos_table.php`
- M `database/migrations/2026_03_19_051203_create_video_categories_table.php`
- A `tests/Database/fixtures.php`
- A `tests/Database/verify.php`
- A `tests/Database/verify.sh`

### Review evidence

- A `docs/testing/phase-01a-screenshots/catalogue-1024.png`
- A `docs/testing/phase-01a-screenshots/catalogue-1440.png`
- A `docs/testing/phase-01a-screenshots/catalogue-320.png`
- A `docs/testing/phase-01a-screenshots/catalogue-375.png`
- A `docs/testing/phase-01a-screenshots/catalogue-768.png`
- A `docs/testing/phase-01a-screenshots/contact-375.png`
- A `docs/testing/phase-01a-screenshots/empty-375.png`
- A `docs/testing/phase-01a-screenshots/error-375.png`
- A `docs/testing/phase-01a-screenshots/login-375.png`
- A `docs/testing/phase-01a-screenshots/modal-375.png`
- A `docs/testing/phase-01a-screenshots/page-375.png`
- A `docs/testing/phase-01a-screenshots/profile-375.png`
- A `docs/testing/phase-01a-screenshots/register-375.png`
- A `docs/testing/phase-01a-screenshots/videos-375.png`
- A `docs/testing/phase-01a-test-report.md`

### Tests and analysis

- M `phpstan.neon`
- A `tests/Browser/public.py`
- M `tests/Feature/Auth/RegistrationTest.php`
- A `tests/Feature/EditorialTest.php`
- M `tests/Feature/ProfileTest.php`
- A `tests/Feature/RemediationTest.php`

### Views and assets

- M `resources/css/app.css`
- M `resources/css/foundation.css`
- M `resources/js/app.js`
- A `resources/js/catalogue.js`
- A `resources/js/tutorials.js`
- M `resources/views/admin/company_setting/index.blade.php`
- M `resources/views/admin/contacts/view.blade.php`
- M `resources/views/admin/dashboard.blade.php`
- M `resources/views/admin/pages/edit.blade.php`
- M `resources/views/admin/solutions/create.blade.php`
- M `resources/views/admin/solutions/edit.blade.php`
- M `resources/views/admin/solutions/feature.blade.php`
- M `resources/views/admin/solutions/index.blade.php`
- M `resources/views/admin/solutions/videos/video.blade.php`
- M `resources/views/admin/users/index.blade.php`
- M `resources/views/components/breadcrumb.blade.php`
- M `resources/views/components/front-layout.blade.php`
- A `resources/views/components/product-link.blade.php`
- M `resources/views/frontend/contact.blade.php`
- M `resources/views/frontend/custom-page.blade.php`
- M `resources/views/frontend/home.blade.php`
- M `resources/views/frontend/videos.blade.php`
- M `resources/views/layouts/admin.blade.php`
- M `resources/views/layouts/guest.blade.php`
- M `resources/views/profile/edit.blade.php`
- M `resources/views/profile/partials/update-profile-information-form.blade.php`
