# Phase 01B • framework lifecycle closeout

Ready for independent review. Development merge is on hold, production remains **NO-GO**, and Phase 02 requires separate authorisation.

## Baseline and decision

Verified a clean feature/phase-01-foundation checkout at d288aa368d8c4751a7d32541acb6042fad843eb5, matching remote and open [draft PR #1](https://github.com/afhamsyafii/senangplatform/pull/1) against main 703420755ae95baeb33e0ad77f99a1c1698ac88f. [Prior run 49454433340](https://github.com/afhamsyafii/senangplatform/actions/runs/49454433340) succeeded. Rechecked both heads before submission.

On 15 December 2026 the [official support table](https://laravel.com/docs/13.x/releases) listed Laravel 12 security fixes until 24 February 2027 and Laravel 13 (released 17 March 2026) until 17 March 2028. Composer show --all identified 13.46.0 as the latest stable 13 release. The [upgrade guide](https://laravel.com/docs/13.x/upgrade), composer prohibits and a targeted update with --with-dependencies --minimal-changes informed b302223. Regression additions are in 0b794ff.

|Component|Reviewed → selected|Reason|
|---|---|---|
|PHP|^8.2 → ^8.3, runtime 8.4.27 unchanged|Framework minimum. Only PHP 8.4 tested|
|laravel/framework|12.77.0 → 13.46.0|Replace root ^12 constraint with ^13.0 for support runway|
|laravel/tinker|2.11.1 → 3.2.0|Previous Illuminate ceiling 12|
|laravel/prompts|0.3.14 → 0.3.29|Framework needs ^0.3.25|
|Pest Laravel plugin|3.2.0 → 4.1.0|Previous constraint limited to Laravel 11/12|
|Pest, PHPUnit, ParaTest|3.8.6 → 4.4.3, 11.5.50 → 12.5.14, 7.8.5 → 7.20.0|Supported test stack and plugin dependencies|

The lock changed 29 versions, added Pest's profanity plugin and Symfony polyfill-php86, and dropped two obsolete Sebastian code-unit packages. Other changes follow the Pest, PHPUnit and coverage dependency tree. Symfony HTML Sanitizer 7.4.26 and existing Symfony components stayed locked. Breeze 2.4.1, Pail 1.2.6, Sail 1.53.0, Collision 8.9.1, Pint 1.32.4 and PHPStan 2.4.0 remain compatible. Larastan is absent. No frontend changes to Vite 7.3.8, Laravel Vite plugin 2.1.0, Tailwind 3.4.19 or Alpine 3.15.8. CI remains PHP 8.4 and Node 24.

## Security and compatibility

- WebBoundary still checks canonical hosts and fails closed outside local/test on insecure scheme, debug, missing key or insecure cookie settings. No additional forwarded proxies are trusted. Normal responses and exceptions retain security headers. Non-local public catalogue, custom page, contact and video routes retain the stricter script policy. Validate proxy handling and TLS on the real host.
- Laravel 13 PreventRequestForgery accepts browser same-origin fetch metadata and falls back to CSRF tokens. No same-site exception or origin-only mode enabled. Forms retain tokens. Missing metadata, sibling-site and cross-site tokenless submissions return 419.
- Existing cookie name, host scope, HttpOnly, SameSite and cache/Redis prefix conventions remain. PHP session serialization is explicit for continuity. No keys or production sessions changed. JSON adoption requires a separate [reauthentication plan](../operations/deployment.md). Cache object restoration is disabled. Current contact and throttling checks use scalar data.
- Breeze login regenerates the session and uses the intended redirect with dashboard fallback to profile. Logout invalidates state and renews the CSRF token. Password recovery retains framework hashing, remember-token rotation, generic responses and log-mailer restrictions. Full cross-device session revocation remains a future identity requirement.
- Validation, safe exception handling, EditorialHtml sanitisation, JS injection protections, exact destination approvals, image validation and persistence, and transaction rollback retain regression coverage. Admin stays denied, registration defaults off and tracking remains detached. No affected custom framework contracts or database query changes required application rewrites.

## Acceptance

Evidence is in the [test matrix](../testing/phase-01b-test-report.md), [deployment assessment](../operations/deployment.md) and [draft PR](https://github.com/afhamsyafii/senangplatform/pull/1).

|ID|Criterion|Result|Evidence|
|---|---|---|---|
|AC-01B-01|Reviewed repository baseline verified.|PASS|Branch, PR and prior CI matched|
|AC-01B-02|Latest compatible stable Laravel 13 version selected.|PASS|Composer metadata and support table|
|AC-01B-03|Dependency compatibility verified.|PASS|Strict validation and locked install|
|AC-01B-04|PHP 8.4 compatibility verified.|PASS|PHP 8.4.27 platform checks and suite|
|AC-01B-05|Existing security controls preserved.|PASS|Security review above and negative tests|
|AC-01B-06|Existing public functionality preserved.|PASS|Both catalogue states, content, contact and tutorials|
|AC-01B-07|Existing personal account access preserved.|PASS|Breeze login and profile across engines|
|AC-01B-08|Registration remains disabled by default.|PASS|Default closed, /register returned 404|
|AC-01B-09|Administrative access remains locked.|PASS|Authenticated denial tests|
|AC-01B-10|Application destination approvals remain enforced.|PASS|Unapproved links suppressed|
|AC-01B-11|All applicable automated tests pass.|PASS|73 tests, 438 assertions|
|AC-01B-12|SQLite database verification passes.|PASS|63/63 on 3.46.1|
|AC-01B-13|MySQL database verification passes.|PASS|63/63 on 8.4.13|
|AC-01B-14|MariaDB database verification passes.|PASS|63/63 on 11.4.14|
|AC-01B-15|Frontend assets compile successfully.|PASS|68 modules built|
|AC-01B-16|Browser regression checks pass.|PASS|15 engine and width combinations|
|AC-01B-17|Dependency security audits reviewed.|PASS|Both package audits clean|
|AC-01B-18|SRS checksum unchanged.|PASS|SHA-256 below|
|AC-01B-19|Deployment isolation assessment documented.|PASS|Repository reviewed, external automation unknown|
|AC-01B-20|Existing draft PR remains unmerged.|PASS|PR #1 open and draft|

SP2-SRS-001 v0.1 remains draft. SHA-256 18262a9b330c764ef4376c64229810c4a2b8500eb06b1107f42ad39d5879ff6f. All 73 [traceability entries](requirements-traceability.md) remain. [Original Phase 01](phase-01-completion-report.md) retains 34 PASS and AC-04 PARTIAL pending hosting verification and lifecycle approval.

## Gates

Before merging, obtain independent review, green CI, owner acceptance of staff lockout and explicit confirmation that external automation cannot deploy main. No deployment workflow was found on main. Webhook settings returned 403. See the [hosting checklist](../operations/deployment.md) for staging, actual schema, restore, operations and security prerequisites. Resolve [owner decisions](../assessment/owner-decisions.md) including privacy and staff continuity before any release. Phase 02 needs explicit scope approval, reconciled specification status, brand, content and verified application destinations.
