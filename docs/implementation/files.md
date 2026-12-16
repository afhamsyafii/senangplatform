# Phase 05A changes from ea86387

[Closeout](phase-05a-closeout-report.md). A added and M modified.

- M `app/Http/Controllers/DiscoveryController.php`
- M `app/Identity/Audit.php`
- M `app/Services/Marketplace.php`
- M `app/Services/Registry.php`
- A `database/migrations/2026_04_04_000001_extend_launch_audit.php`
- M `docs/architecture/application-launcher.md`
- M `docs/architecture/application-registry.md`
- M `docs/implementation/files.md`
- M `docs/implementation/phase-05-completion-report.md`
- A `docs/implementation/phase-05a-closeout-report.md`
- M `docs/implementation/requirements-traceability.md`
- M `docs/operations/application-emergency-disable.md`
- M `docs/security/destination-approval.md`
- M `docs/security/hub-access-control.md`
- M `docs/security/launcher-threat-model.md`
- A `docs/testing/phase-05a-screenshots/README.md`
- A `docs/testing/phase-05a-screenshots/account-menu-1440.png`
- A `docs/testing/phase-05a-screenshots/account-menu-375.png`
- A `docs/testing/phase-05a-screenshots/after-1440.png`
- A `docs/testing/phase-05a-screenshots/after-375.png`
- A `docs/testing/phase-05a-screenshots/before-1440.png`
- A `docs/testing/phase-05a-screenshots/before-375.png`
- A `docs/testing/phase-05a-screenshots/clear-confirm-1440.png`
- A `docs/testing/phase-05a-screenshots/clear-confirm-375.png`
- A `docs/testing/phase-05a-screenshots/cleared-1440.png`
- A `docs/testing/phase-05a-screenshots/cleared-375.png`
- A `docs/testing/phase-05a-screenshots/denied-1440.png`
- A `docs/testing/phase-05a-screenshots/denied-375.png`
- A `docs/testing/phase-05a-screenshots/details-1440.png`
- A `docs/testing/phase-05a-screenshots/details-375.png`
- A `docs/testing/phase-05a-screenshots/directory-1440.png`
- A `docs/testing/phase-05a-screenshots/directory-375.png`
- A `docs/testing/phase-05a-screenshots/discover-1440.png`
- A `docs/testing/phase-05a-screenshots/discover-375.png`
- A `docs/testing/phase-05a-screenshots/empty-1440.png`
- A `docs/testing/phase-05a-screenshots/empty-375.png`
- A `docs/testing/phase-05a-screenshots/empty-library-1440.png`
- A `docs/testing/phase-05a-screenshots/empty-library-375.png`
- A `docs/testing/phase-05a-screenshots/favourites-1440.png`
- A `docs/testing/phase-05a-screenshots/favourites-375.png`
- A `docs/testing/phase-05a-screenshots/filtered-1440.png`
- A `docs/testing/phase-05a-screenshots/filtered-375.png`
- A `docs/testing/phase-05a-screenshots/library-1440.png`
- A `docs/testing/phase-05a-screenshots/library-375.png`
- A `docs/testing/phase-05a-screenshots/multiple-favourites-1440.png`
- A `docs/testing/phase-05a-screenshots/multiple-favourites-375.png`
- A `docs/testing/phase-05a-screenshots/navigation-375.png`
- A `docs/testing/phase-05a-screenshots/onboarding-1440.png`
- A `docs/testing/phase-05a-screenshots/onboarding-375.png`
- A `docs/testing/phase-05a-screenshots/preferences-1440.png`
- A `docs/testing/phase-05a-screenshots/preferences-375.png`
- A `docs/testing/phase-05a-screenshots/recent-1440.png`
- A `docs/testing/phase-05a-screenshots/recent-375.png`
- A `docs/testing/phase-05a-screenshots/settings-1440.png`
- A `docs/testing/phase-05a-screenshots/settings-375.png`
- A `docs/testing/phase-05a-screenshots/synthetic-receipt-1440.png`
- A `docs/testing/phase-05a-screenshots/synthetic-receipt-375.png`
- A `docs/testing/phase-05a-screenshots/unavailable-1440.png`
- A `docs/testing/phase-05a-screenshots/unavailable-375.png`
- A `docs/testing/phase-05a-screenshots/unknown-metadata-1440.png`
- A `docs/testing/phase-05a-screenshots/unknown-metadata-375.png`
- A `docs/testing/phase-05a-screenshots/workspace-1440.png`
- A `docs/testing/phase-05a-screenshots/workspace-375.png`
- A `docs/testing/phase-05a-test-report.md`
- M `resources/css/hub.css`
- M `resources/js/hub.js`
- M `resources/views/components/hub/actions.blade.php`
- A `resources/views/components/hub/launch.blade.php`
- A `resources/views/components/hub/preview.blade.php`
- M `resources/views/hub/overview.blade.php`
- M `tests/Browser/hub.py`
- M `tests/Database/marketplace.php`
- A `tests/Database/reviewed-metadata.php`
- M `tests/Database/verify.php`
- M `tests/Feature/MarketplaceTest.php`

# Phase 05 changes from ebcef1c

[Review report](phase-05-completion-report.md). A added and M modified.

- A `app/Http/Controllers/MarketplaceController.php`
- A `app/Services/Marketplace.php`
- A `app/Services/Registry.php`
- A `database/migrations/2026_04_03_000001_create_marketplace.php`
- A `docs/architecture/application-launcher.md`
- A `docs/architecture/application-registry.md`
- A `docs/architecture/saved-applications.md`
- A `docs/content/application-destination-register.md`
- A `docs/governance/decisions/SP2-ODR-003.md`
- A `docs/implementation/phase-05-completion-report.md`
- A `docs/operations/application-emergency-disable.md`
- A `docs/security/destination-approval.md`
- A `docs/security/launcher-threat-model.md`
- A `docs/testing/phase-05-screenshots/README.md`
- A `docs/testing/phase-05-screenshots/account-menu-1440.png`
- A `docs/testing/phase-05-screenshots/account-menu-375.png`
- A `docs/testing/phase-05-screenshots/after-1440.png`
- A `docs/testing/phase-05-screenshots/after-375.png`
- A `docs/testing/phase-05-screenshots/before-1440.png`
- A `docs/testing/phase-05-screenshots/before-375.png`
- A `docs/testing/phase-05-screenshots/clear-confirm-1440.png`
- A `docs/testing/phase-05-screenshots/clear-confirm-375.png`
- A `docs/testing/phase-05-screenshots/cleared-1440.png`
- A `docs/testing/phase-05-screenshots/cleared-375.png`
- A `docs/testing/phase-05-screenshots/denied-1440.png`
- A `docs/testing/phase-05-screenshots/denied-375.png`
- A `docs/testing/phase-05-screenshots/details-1440.png`
- A `docs/testing/phase-05-screenshots/details-375.png`
- A `docs/testing/phase-05-screenshots/directory-1440.png`
- A `docs/testing/phase-05-screenshots/directory-375.png`
- A `docs/testing/phase-05-screenshots/discover-1440.png`
- A `docs/testing/phase-05-screenshots/discover-375.png`
- A `docs/testing/phase-05-screenshots/empty-1440.png`
- A `docs/testing/phase-05-screenshots/empty-375.png`
- A `docs/testing/phase-05-screenshots/empty-library-1440.png`
- A `docs/testing/phase-05-screenshots/empty-library-375.png`
- A `docs/testing/phase-05-screenshots/favourites-1440.png`
- A `docs/testing/phase-05-screenshots/favourites-375.png`
- A `docs/testing/phase-05-screenshots/filtered-1440.png`
- A `docs/testing/phase-05-screenshots/filtered-375.png`
- A `docs/testing/phase-05-screenshots/library-1440.png`
- A `docs/testing/phase-05-screenshots/library-375.png`
- A `docs/testing/phase-05-screenshots/navigation-375.png`
- A `docs/testing/phase-05-screenshots/onboarding-1440.png`
- A `docs/testing/phase-05-screenshots/onboarding-375.png`
- A `docs/testing/phase-05-screenshots/preferences-1440.png`
- A `docs/testing/phase-05-screenshots/preferences-375.png`
- A `docs/testing/phase-05-screenshots/recent-1440.png`
- A `docs/testing/phase-05-screenshots/recent-375.png`
- A `docs/testing/phase-05-screenshots/settings-1440.png`
- A `docs/testing/phase-05-screenshots/settings-375.png`
- A `docs/testing/phase-05-screenshots/synthetic-receipt-1440.png`
- A `docs/testing/phase-05-screenshots/synthetic-receipt-375.png`
- A `docs/testing/phase-05-screenshots/workspace-1440.png`
- A `docs/testing/phase-05-screenshots/workspace-375.png`
- A `docs/testing/phase-05-test-report.md`
- A `resources/js/billing.js`
- A `resources/views/components/hub/actions.blade.php`
- A `resources/views/hub/library.blade.php`
- A `resources/views/hub/recent.blade.php`
- A `tests/Browser/synthetic.py`
- A `tests/Database/marketplace.php`
- A `tests/Feature/MarketplaceTest.php`
- M `AGENTS.md`
- M `README.md`
- M `app/Http/Controllers/DiscoveryController.php`
- M `app/Http/Controllers/HubController.php`
- M `app/Http/Middleware/WebBoundary.php`
- M `app/Http/Requests/DiscoveryRequest.php`
- M `app/Identity/Role.php`
- M `app/Identity/Sessions.php`
- M `app/Services/PublicCatalogue.php`
- M `app/Support/EditorialHtml.php`
- M `config/platform.php`
- M `docs/architecture/hub-architecture.md`
- M `docs/assessment/owner-decisions.md`
- M `docs/design/hub-information-architecture.md`
- M `docs/implementation/files.md`
- M `docs/implementation/requirements-traceability.md`
- M `docs/implementation/roadmap.md`
- M `docs/security/hub-access-control.md`
- M `docs/security/roles-permissions-matrix.md`
- M `phpstan.neon`
- M `resources/css/hub.css`
- M `resources/js/hub.js`
- M `resources/js/site.js`
- M `resources/views/components/hub/cards.blade.php`
- M `resources/views/components/hub/icon.blade.php`
- M `resources/views/components/hub/layout.blade.php`
- M `resources/views/components/site/pricing.blade.php`
- M `resources/views/hub/apps.blade.php`
- M `resources/views/hub/detail.blade.php`
- M `resources/views/hub/discover.blade.php`
- M `resources/views/hub/overview.blade.php`
- M `routes/console.php`
- M `routes/hub.php`
- M `tests/Browser/hub.py`
- M `tests/Database/race.php`
- M `tests/Database/transitions.php`
- M `tests/Database/verify.php`
- M `tests/Feature/FoundationTest.php`

# Phase 04 changes from 7363c48

[Review report](phase-04-completion-report.md). A added and M modified.

- A `app/Http/Controllers/HubController.php`
- A `app/Services/MemberPreferences.php`
- A `database/migrations/2026_04_02_000001_create_member_preferences.php`
- A `docs/architecture/hub-architecture.md`
- A `docs/architecture/member-preferences.md`
- A `docs/design/hub-design-system.md`
- A `docs/design/hub-information-architecture.md`
- A `docs/implementation/phase-04-completion-report.md`
- A `docs/security/hub-access-control.md`
- A `docs/testing/phase-04-screenshots/README.md`
- A `docs/testing/phase-04-screenshots/account-menu-1440.png`
- A `docs/testing/phase-04-screenshots/account-menu-375.png`
- A `docs/testing/phase-04-screenshots/after-1440.png`
- A `docs/testing/phase-04-screenshots/after-375.png`
- A `docs/testing/phase-04-screenshots/before-1440.png`
- A `docs/testing/phase-04-screenshots/before-375.png`
- A `docs/testing/phase-04-screenshots/denied-1440.png`
- A `docs/testing/phase-04-screenshots/denied-375.png`
- A `docs/testing/phase-04-screenshots/details-1440.png`
- A `docs/testing/phase-04-screenshots/details-375.png`
- A `docs/testing/phase-04-screenshots/directory-1440.png`
- A `docs/testing/phase-04-screenshots/directory-375.png`
- A `docs/testing/phase-04-screenshots/discover-1440.png`
- A `docs/testing/phase-04-screenshots/discover-375.png`
- A `docs/testing/phase-04-screenshots/empty-1440.png`
- A `docs/testing/phase-04-screenshots/empty-375.png`
- A `docs/testing/phase-04-screenshots/filtered-1440.png`
- A `docs/testing/phase-04-screenshots/filtered-375.png`
- A `docs/testing/phase-04-screenshots/navigation-375.png`
- A `docs/testing/phase-04-screenshots/onboarding-1440.png`
- A `docs/testing/phase-04-screenshots/onboarding-375.png`
- A `docs/testing/phase-04-screenshots/preferences-1440.png`
- A `docs/testing/phase-04-screenshots/preferences-375.png`
- A `docs/testing/phase-04-screenshots/settings-1440.png`
- A `docs/testing/phase-04-screenshots/settings-375.png`
- A `docs/testing/phase-04-test-report.md`
- A `resources/css/hub.css`
- A `resources/js/hub.js`
- A `resources/views/components/hub/cards.blade.php`
- A `resources/views/components/hub/icon.blade.php`
- A `resources/views/components/hub/layout.blade.php`
- A `resources/views/hub/apps.blade.php`
- A `resources/views/hub/detail.blade.php`
- A `resources/views/hub/discover.blade.php`
- A `resources/views/hub/invalid.blade.php`
- A `resources/views/hub/overview.blade.php`
- A `resources/views/hub/preferences.blade.php`
- A `resources/views/hub/settings.blade.php`
- A `routes/hub.php`
- A `tests/Browser/hub.py`
- A `tests/Feature/HubTest.php`
- M `AGENTS.md`
- M `README.md`
- M `app/Http/Controllers/DiscoveryController.php`
- M `app/Http/Middleware/WebBoundary.php`
- M `app/Http/Requests/DiscoveryRequest.php`
- M `app/Identity/Sessions.php`
- M `bootstrap/app.php`
- M `docs/assessment/owner-decisions.md`
- M `docs/implementation/files.md`
- M `docs/implementation/requirements-traceability.md`
- M `docs/implementation/roadmap.md`
- M `lang/en/questions.php`
- M `phpstan.neon`
- M `resources/views/components/site/header.blade.php`
- M `resources/views/frontend/about.blade.php`
- M `resources/views/frontend/home.blade.php`
- M `routes/web.php`
- M `tests/Browser/identity.py`
- M `tests/Browser/public.py`
- M `tests/Database/race.php`
- M `tests/Database/transitions.php`
- M `tests/Database/verify.php`
- M `tests/Feature/FoundationTest.php`
- M `tests/Feature/IdentityCloseoutTest.php`
- M `tests/Feature/PublicDiscoveryTest.php`
- M `vite.config.js`

# Phase 03A amendment from bf78c7e

[Security closeout](phase-03a-closeout-report.md) and [verification](../testing/phase-03a-test-report.md). A added and M modified.

- M `docs/implementation/files.md`
- M `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
- M `app/Http/Controllers/Auth/EmailVerificationNotificationController.php`
- M `app/Http/Controllers/Auth/NewPasswordController.php`
- M `app/Http/Controllers/Auth/PasswordResetLinkController.php`
- M `app/Http/Controllers/Auth/RegisteredUserController.php`
- M `app/Http/Controllers/ProfileController.php`
- A `app/Http/Middleware/IdentityBudget.php`
- M `app/Http/Middleware/IdentitySession.php`
- M `app/Http/Middleware/WebBoundary.php`
- M `app/Identity/Administration.php`
- A `app/Identity/Attempts.php`
- M `app/Identity/Notice.php`
- M `app/Identity/Sessions.php`
- M `bootstrap/app.php`
- M `composer.lock`
- A `database/migrations/2026_04_01_000002_create_identity_attempts.php`
- A `database/migrations/2026_04_01_000003_index_sqlite_grants.php`
- M `docs/architecture/identity-architecture.md`
- M `docs/architecture/identity-data-model.md`
- M `docs/governance/identity-policy.md`
- M `docs/implementation/phase-03-completion-report.md`
- A `docs/implementation/phase-03a-closeout-report.md`
- M `docs/implementation/requirements-traceability.md`
- M `docs/operations/account-recovery.md`
- M `docs/operations/identity-migration.md`
- M `docs/operations/security-incident-response.md`
- M `docs/security/authentication-threat-model.md`
- M `docs/security/mfa-policy.md`
- M `docs/security/session-management.md`
- A `docs/testing/phase-03a-screenshots/acknowledgement-1440.png`
- A `docs/testing/phase-03a-screenshots/acknowledgement-375.png`
- A `docs/testing/phase-03a-screenshots/challenge-1440.png`
- A `docs/testing/phase-03a-screenshots/challenge-375.png`
- A `docs/testing/phase-03a-screenshots/email-confirmation-1440.png`
- A `docs/testing/phase-03a-screenshots/email-confirmation-375.png`
- A `docs/testing/phase-03a-screenshots/enrolled-1440.png`
- A `docs/testing/phase-03a-screenshots/enrolled-375.png`
- A `docs/testing/phase-03a-screenshots/forgot-1440.png`
- A `docs/testing/phase-03a-screenshots/forgot-375.png`
- A `docs/testing/phase-03a-screenshots/pending-1440.png`
- A `docs/testing/phase-03a-screenshots/pending-375.png`
- A `docs/testing/phase-03a-screenshots/registration-1440.png`
- A `docs/testing/phase-03a-screenshots/registration-375.png`
- A `docs/testing/phase-03a-screenshots/restricted-1440.png`
- A `docs/testing/phase-03a-screenshots/restricted-375.png`
- A `docs/testing/phase-03a-screenshots/sessions-1440.png`
- A `docs/testing/phase-03a-screenshots/sessions-375.png`
- A `docs/testing/phase-03a-screenshots/verification-1440.png`
- A `docs/testing/phase-03a-screenshots/verification-375.png`
- A `docs/testing/phase-03a-test-report.md`
- M `phpstan.neon`
- M `resources/views/auth/forgot-password.blade.php`
- M `resources/views/auth/register.blade.php`
- M `resources/views/auth/verify-email.blade.php`
- M `resources/views/components/identity.blade.php`
- M `resources/views/components/site/header.blade.php`
- M `resources/views/profile/account.blade.php`
- A `resources/views/profile/email.blade.php`
- M `routes/auth.php`
- M `routes/console.php`
- M `routes/web.php`
- M `tests/Browser/identity.py`
- M `tests/Database/identity.php`
- M `tests/Database/race.php`
- A `tests/Database/transitions.php`
- M `tests/Database/verify.php`
- M `tests/Feature/Auth/RegistrationTest.php`
- A `tests/Feature/IdentityCloseoutTest.php`
- M `tests/Feature/IdentityTest.php`
- M `tests/Feature/RemediationTest.php`

# Phase 03 changes from a3d04c1

A added, M modified, D removed. See [verification](../testing/phase-03-test-report.md).

- M `docs/implementation/files.md`
- M `.env.example`
- M `AGENTS.md`
- M `README.md`
- M `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
- M `app/Http/Controllers/Auth/ConfirmablePasswordController.php`
- M `app/Http/Controllers/Auth/EmailVerificationNotificationController.php`
- M `app/Http/Controllers/Auth/EmailVerificationPromptController.php`
- M `app/Http/Controllers/Auth/NewPasswordController.php`
- M `app/Http/Controllers/Auth/PasswordController.php`
- M `app/Http/Controllers/Auth/PasswordResetLinkController.php`
- M `app/Http/Controllers/Auth/RegisteredUserController.php`
- A `app/Http/Controllers/Auth/SecurityController.php`
- M `app/Http/Controllers/Auth/VerifyEmailController.php`
- M `app/Http/Controllers/ProfileController.php`
- A `app/Http/Middleware/IdentitySession.php`
- M `app/Http/Middleware/WebBoundary.php`
- D `app/Http/Requests/Auth/LoginRequest.php`
- M `app/Http/Requests/ProfileUpdateRequest.php`
- A `app/Identity/Administration.php`
- A `app/Identity/Audit.php`
- A `app/Identity/Factors.php`
- A `app/Identity/Notice.php`
- A `app/Identity/Role.php`
- A `app/Identity/Sessions.php`
- M `app/Models/User.php`
- M `bootstrap/app.php`
- M `composer.json`
- M `composer.lock`
- M `config/auth.php`
- M `config/database.php`
- A `config/hashing.php`
- M `config/platform.php`
- M `config/session.php`
- A `database/migrations/2026_04_01_000001_extend_identity.php`
- A `docs/architecture/identity-architecture.md`
- A `docs/architecture/identity-data-model.md`
- M `docs/assessment/owner-decisions.md`
- A `docs/governance/decisions/SP2-ODR-002.md`
- A `docs/governance/identity-policy.md`
- A `docs/implementation/phase-03-completion-report.md`
- M `docs/implementation/requirements-traceability.md`
- M `docs/implementation/roadmap.md`
- A `docs/operations/account-recovery.md`
- A `docs/operations/administrator-bootstrap.md`
- A `docs/operations/identity-migration.md`
- A `docs/operations/security-incident-response.md`
- A `docs/security/authentication-threat-model.md`
- A `docs/security/mfa-policy.md`
- A `docs/security/roles-permissions-matrix.md`
- A `docs/security/session-management.md`
- A `docs/testing/phase-03-screenshots/challenge-1440.png`
- A `docs/testing/phase-03-screenshots/challenge-375.png`
- A `docs/testing/phase-03-screenshots/confirmation-1440.png`
- A `docs/testing/phase-03-screenshots/confirmation-375.png`
- A `docs/testing/phase-03-screenshots/deletion-1440.png`
- A `docs/testing/phase-03-screenshots/deletion-375.png`
- A `docs/testing/phase-03-screenshots/denied-1440.png`
- A `docs/testing/phase-03-screenshots/denied-375.png`
- A `docs/testing/phase-03-screenshots/enrolled-1440.png`
- A `docs/testing/phase-03-screenshots/enrolled-375.png`
- A `docs/testing/phase-03-screenshots/forgot-1440.png`
- A `docs/testing/phase-03-screenshots/forgot-375.png`
- A `docs/testing/phase-03-screenshots/login-1440.png`
- A `docs/testing/phase-03-screenshots/login-375.png`
- A `docs/testing/phase-03-screenshots/pending-1440.png`
- A `docs/testing/phase-03-screenshots/pending-375.png`
- A `docs/testing/phase-03-screenshots/profile-1440.png`
- A `docs/testing/phase-03-screenshots/profile-375.png`
- A `docs/testing/phase-03-screenshots/registration-1440.png`
- A `docs/testing/phase-03-screenshots/registration-375.png`
- A `docs/testing/phase-03-screenshots/restricted-1440.png`
- A `docs/testing/phase-03-screenshots/restricted-375.png`
- A `docs/testing/phase-03-screenshots/sessions-1440.png`
- A `docs/testing/phase-03-screenshots/sessions-375.png`
- A `docs/testing/phase-03-screenshots/validation-1440.png`
- A `docs/testing/phase-03-screenshots/validation-375.png`
- A `docs/testing/phase-03-screenshots/verification-1440.png`
- A `docs/testing/phase-03-screenshots/verification-375.png`
- A `docs/testing/phase-03-test-report.md`
- M `lang/en/questions.php`
- M `phpstan.neon`
- M `resources/css/site.css`
- M `resources/js/site.js`
- A `resources/views/auth/challenge.blade.php`
- A `resources/views/auth/codes.blade.php`
- M `resources/views/auth/confirm-password.blade.php`
- M `resources/views/auth/forgot-password.blade.php`
- M `resources/views/auth/login.blade.php`
- M `resources/views/auth/register.blade.php`
- M `resources/views/auth/reset-password.blade.php`
- A `resources/views/auth/setup.blade.php`
- M `resources/views/auth/verify-email.blade.php`
- A `resources/views/components/credential.blade.php`
- A `resources/views/components/identity.blade.php`
- A `resources/views/components/new-password.blade.php`
- M `resources/views/frontend/home.blade.php`
- M `resources/views/profile/account.blade.php`
- D `resources/views/profile/partials/delete-user-form.blade.php`
- D `resources/views/profile/partials/update-password-form.blade.php`
- D `resources/views/profile/partials/update-profile-information-form.blade.php`
- A `resources/views/profile/security.blade.php`
- M `routes/auth.php`
- M `routes/console.php`
- M `routes/web.php`
- A `tests/Browser/identity.py`
- M `tests/Database/fixtures.php`
- A `tests/Database/identity.php`
- A `tests/Database/race.php`
- M `tests/Database/verify.php`
- M `tests/Database/verify.sh`
- M `tests/Feature/Auth/PasswordResetTest.php`
- M `tests/Feature/Auth/PasswordUpdateTest.php`
- M `tests/Feature/Auth/RegistrationTest.php`
- A `tests/Feature/IdentityTest.php`
- M `tests/Feature/ProfileTest.php`
- M `tests/Feature/RemediationTest.php`
- M `tests/TestCase.php`

# Phase 02A amendment from 424b354

A added, M modified. The original Phase 02 inventory follows.

- M `app/Http/Controllers/HomeController.php`
- M `app/Services/PublicNavigation.php`
- M `docs/architecture/catalogue-architecture.md`
- M `docs/architecture/public-website.md`
- M `docs/content/application-content-inventory.md`
- M `docs/design/public-information-architecture.md`
- M `docs/implementation/files.md`
- M `docs/implementation/phase-02-completion-report.md`
- A `docs/implementation/phase-02a-closeout-report.md`
- M `docs/implementation/requirements-traceability.md`
- A `docs/testing/phase-02a-screenshots/footer-1440.png`
- A `docs/testing/phase-02a-screenshots/footer-375.png`
- A `docs/testing/phase-02a-screenshots/home-1440.png`
- A `docs/testing/phase-02a-screenshots/home-375.png`
- A `docs/testing/phase-02a-screenshots/hub-1440.png`
- A `docs/testing/phase-02a-screenshots/hub-375.png`
- A `docs/testing/phase-02a-screenshots/validation-1440.png`
- A `docs/testing/phase-02a-screenshots/validation-375.png`
- A `docs/testing/phase-02a-test-report.md`
- M `resources/css/site.css`
- M `resources/views/components/site/footer.blade.php`
- M `resources/views/frontend/contact.blade.php`
- M `resources/views/frontend/home.blade.php`
- M `tests/Browser/public.py`
- A `tests/Database/public.php`
- M `tests/Database/verify.php`
- M `tests/Database/verify.sh`
- M `tests/Feature/PublicDiscoveryTest.php`
- M `tests/Feature/RemediationTest.php`

# Phase 02 file inventory from 26bc4b8

A added, M modified, D removed. The static robots file is replaced by a dynamic route. Historical inventory follows.

- M `AGENTS.md`
- M `README.md`
- A `app/Http/Controllers/DiscoveryController.php`
- M `app/Http/Controllers/HomeController.php`
- M `app/Http/Controllers/PageController.php`
- A `app/Http/Controllers/PublicIndexController.php`
- M `app/Http/Controllers/SolutionController.php`
- M `app/Http/Middleware/WebBoundary.php`
- A `app/Http/Requests/DiscoveryRequest.php`
- A `app/Services/PublicCatalogue.php`
- A `app/Services/PublicNavigation.php`
- A `docs/architecture/catalogue-architecture.md`
- A `docs/architecture/public-website.md`
- M `docs/assessment/application-inventory.md`
- M `docs/assessment/owner-decisions.md`
- A `docs/content/application-content-inventory.md`
- A `docs/content/content-approval-register.md`
- A `docs/design/public-design-system.md`
- A `docs/design/public-information-architecture.md`
- A `docs/governance/decisions/SP2-ODR-001.md`
- M `docs/implementation/files.md`
- A `docs/implementation/phase-02-completion-report.md`
- M `docs/implementation/requirements-traceability.md`
- M `docs/implementation/roadmap.md`
- M `docs/operations/deployment.md`
- A `docs/operations/public-url-mapping.md`
- M `docs/testing/phase-01b-test-report.md`
- A `docs/testing/phase-02-screenshots/about-1440.png`
- A `docs/testing/phase-02-screenshots/about-375.png`
- A `docs/testing/phase-02-screenshots/catalogue-1440.png`
- A `docs/testing/phase-02-screenshots/catalogue-375.png`
- A `docs/testing/phase-02-screenshots/contact-1440.png`
- A `docs/testing/phase-02-screenshots/contact-375.png`
- A `docs/testing/phase-02-screenshots/detail-1440.png`
- A `docs/testing/phase-02-screenshots/detail-375.png`
- A `docs/testing/phase-02-screenshots/empty-1440.png`
- A `docs/testing/phase-02-screenshots/empty-375.png`
- A `docs/testing/phase-02-screenshots/empty-search-1440.png`
- A `docs/testing/phase-02-screenshots/empty-search-375.png`
- A `docs/testing/phase-02-screenshots/faq-1440.png`
- A `docs/testing/phase-02-screenshots/faq-375.png`
- A `docs/testing/phase-02-screenshots/home-1440.png`
- A `docs/testing/phase-02-screenshots/home-375.png`
- A `docs/testing/phase-02-screenshots/knowledge-1440.png`
- A `docs/testing/phase-02-screenshots/knowledge-375.png`
- A `docs/testing/phase-02-screenshots/menu-375.png`
- A `docs/testing/phase-02-screenshots/modal-375.png`
- A `docs/testing/phase-02-screenshots/page-1440.png`
- A `docs/testing/phase-02-screenshots/page-375.png`
- A `docs/testing/phase-02-screenshots/solutions-1440.png`
- A `docs/testing/phase-02-screenshots/solutions-375.png`
- A `docs/testing/phase-02-screenshots/videos-1440.png`
- A `docs/testing/phase-02-screenshots/videos-375.png`
- A `docs/testing/phase-02-test-report.md`
- A `lang/en/questions.php`
- A `lang/en/usecases.php`
- M `phpstan.neon`
- D `public/robots.txt`
- A `resources/css/site.css`
- A `resources/js/site.js`
- A `resources/views/components/site/access.blade.php`
- A `resources/views/components/site/arrow.blade.php`
- A `resources/views/components/site/card.blade.php`
- A `resources/views/components/site/ecosystem.blade.php`
- A `resources/views/components/site/footer.blade.php`
- A `resources/views/components/site/header.blade.php`
- A `resources/views/components/site/layout.blade.php`
- A `resources/views/components/site/mark.blade.php`
- A `resources/views/components/site/pager.blade.php`
- A `resources/views/components/site/pricing.blade.php`
- A `resources/views/components/site/questions.blade.php`
- A `resources/views/components/site/search.blade.php`
- A `resources/views/components/site/tutorials.blade.php`
- A `resources/views/frontend/about.blade.php`
- M `resources/views/frontend/contact.blade.php`
- M `resources/views/frontend/custom-page.blade.php`
- A `resources/views/frontend/detail.blade.php`
- A `resources/views/frontend/directory.blade.php`
- A `resources/views/frontend/faq.blade.php`
- M `resources/views/frontend/home.blade.php`
- A `resources/views/frontend/invalid.blade.php`
- A `resources/views/frontend/knowledge.blade.php`
- A `resources/views/frontend/sitemap.blade.php`
- A `resources/views/frontend/solutions.blade.php`
- A `resources/views/frontend/unavailable.blade.php`
- M `resources/views/frontend/videos.blade.php`
- M `routes/web.php`
- M `tests/Browser/public.py`
- M `tests/Feature/EditorialTest.php`
- A `tests/Feature/PublicDiscoveryTest.php`
- M `vite.config.js`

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
