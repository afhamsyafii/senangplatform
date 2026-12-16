# Phase 03 · Central authentication and identity

## A. Executive verdict

Development implementation passes local verification. Independent technical review and explicit owner acceptance remain pending. No production, administration or registration activation.

## B. Baseline and delivery

PR #2 at 7ee95c478a5c2192a5807e7af788c8a344e48c7f passed run 49490677369. Its tree matches the owner-confirmed merge a3d04c1a590585f9d795bd84fafc4d786b542d0d. Created feature/phase-03-central-authentication from verified origin/main with no intervening changes. Development code ends at 59a9996. The draft PR records the full delivery SHA, URL and CI results. No main write or automatic merge.

## C–D. Architecture and migration

The [route matrix](../architecture/identity-architecture.md) and [data model](../architecture/identity-data-model.md) describe the Laravel web guard, restricted states, grant registry and enum permissions. The [upgrade plan](../operations/identity-migration.md) preserves original columns and credentials, stops on ambiguous addresses, grants no historical staff access and requires fresh sessions. No live records inspected.

## E–G. Registration, sign-in, recovery and MFA

[SP2-ODR-002](../governance/decisions/SP2-ODR-002.md) and the [policy](../governance/identity-policy.md) govern synthetic-only registration, atomic version acceptance, signed verification and password policy. Broker token checks and destruction share a user lock. Enrolled users complete a bounded second step before guard authentication. See [factor policy](../security/mfa-policy.md) and [recovery](../operations/account-recovery.md).

## H–K. Accounts, operators, lifecycle and audit

Profile image safeguards remain. Password-confirmed address requests retain the old address until signed confirmation. [Session controls](../security/session-management.md) enforce expiry and revocation. [Role permissions](../security/roles-permissions-matrix.md) and [private bootstrap](../operations/administrator-bootstrap.md) never open legacy administration. Suspension revokes grants. Pending deletion restricts an account until cancellation or future authorised handling. Structured actor, target, event, outcome and timestamp records support [incident response](../operations/security-incident-response.md). No automatic erasure or audit editing surface.

## L–N. UI and verification

[Browser captures](../testing/phase-03-screenshots/) show the Phase 02 design applied to account forms. [Verification report](../testing/phase-03-test-report.md) records 119 Pest tests, 929 assertions, 231 database checks, 62 strict public HTTP checks, independent races, browser smoke runs and engineering gates.

## O. Acceptance criteria reassessed for Phase 03A

Each row was reassessed against [Phase 03A verification](../testing/phase-03a-test-report.md). Original implementation and CI figures above describe the earlier reviewed head. PASS applies to the authorised development scope. See the draft PR for delivery evidence. Operational and legal gates remain closed.

|ID|Criterion|Status|Evidence|
|---|---|---|---|
|AC-03-01|Owner-authorised merged baseline verified.|PASS|PR #2 and origin/main tree comparison in B|
|AC-03-02|SRS and governance preserved.|PASS|SHA-256 recheck in P|
|AC-03-03|Identity policies and approval status documented.|PASS|ODR-002 and governance/identity-policy.md|
|AC-03-04|Existing public functionality preserved.|PASS|Public browser suite, 62 strict HTTP checks|
|AC-03-05|Identity schema justified and additive.|PASS|Original schema plus isolated budget storage and SQLite index|
|AC-03-06|Existing account identities preserved.|PASS|Original-column snapshots on three engines|
|AC-03-07|Email normalisation collision handling verified.|PASS|Collision fixture blocks before DDL on three engines|
|AC-03-08|Legacy upgrade verified.|PASS|Archived populated upgrade and reapplication|
|AC-03-09|Registration implemented.|PASS|Neutral guest registration, synthetic mail and authenticated verification|
|AC-03-10|Registration disabled by default.|PASS|RemediationTest GET and POST denial|
|AC-03-11|Legal acceptance gate implemented.|PASS|IdentityTest missing gates, version and acknowledgement|
|AC-03-12|Public privilege assignment prevented.|PASS|Explicit fields and member default, attempted role escalation|
|AC-03-13|Email verification implemented.|PASS|EmailVerificationTest and signed browser link|
|AC-03-14|Unverified membership restricted.|PASS|Unverified security redirect in IdentityTest|
|AC-03-15|Secure login verified.|PASS|AuthenticationTest and verified browser login|
|AC-03-16|Authentication throttling verified.|PASS|Atomic reservations on three engines with account and origin limits|
|AC-03-17|Generic failure handling verified.|PASS|AuthenticationTest, suspended credentials and generic recovery|
|AC-03-18|Session regeneration verified.|PASS|Rotated ID and recaller absence in IdentityTest|
|AC-03-19|Safe intended destinations verified.|PASS|External intended target ignored, allowlisted internal routes|
|AC-03-20|Password policy and hashing verified.|PASS|Long Unicode, 14/15 boundary and bcrypt migration|
|AC-03-21|Password reset expiry and one-time use verified.|PASS|Expiry, wrong identity, suspension, replay and reset race|
|AC-03-22|Password reset session revocation verified.|PASS|Reset grant removal and mandatory MFA retained|
|AC-03-23|TOTP enrolment implemented.|PASS|Manual setup, encryption and confirmation tests|
|AC-03-24|TOTP challenge implemented.|PASS|Password-only pending state and successful OTP challenge|
|AC-03-25|TOTP replay protection verified.|PASS|Old period rejection and three independent races|
|AC-03-26|Recovery-code storage and atomic redemption verified.|PASS|Digest and one-winner recovery checks|
|AC-03-27|Mandatory staff MFA verified.|PASS|Staff missing factor denied and disable forbidden|
|AC-03-28|MFA bypass prevention verified.|PASS|Direct profile and stale pending proof denial|
|AC-03-29|Personal profile preserved.|PASS|ProfileTest and RemediationTest image safeguards|
|AC-03-30|Pending email change verified.|PASS|Signed preview, CSRF and password POST, competition and replay tests|
|AC-03-31|Account security interface implemented.|PASS|Security screen and browser captures|
|AC-03-32|Own-session listing verified.|PASS|Foreign UUID absent from rendered sessions|
|AC-03-33|Individual session revocation verified.|PASS|Second browser loses access and foreign reference denied|
|AC-03-34|All-other-session revocation verified.|PASS|Others action leaves current grant|
|AC-03-35|Session expiry and stale-access prevention verified.|PASS|Member and staff expiry plus stale UUID rejection|
|AC-03-36|Foundational roles and permissions established.|PASS|Role enum, permission matrix and invalid DB role rejection|
|AC-03-37|Self-elevation prevented.|PASS|Protected profile fields and rejected assignment|
|AC-03-38|Last-super-admin protection verified.|PASS|Sole super cannot suspend self, delegated actor denied|
|AC-03-39|Secure CLI bootstrap implemented.|PASS|Interactive guard and concurrent first-use test|
|AC-03-40|No real privileged account provisioned.|PASS|Synthetic fixtures only, no production command|
|AC-03-41|Legacy admin controllers remain safely locked.|PASS|FoundationTest route inventory and super-admin HTTP denial|
|AC-03-42|Account suspension and revocation verified.|PASS|Suspension eligibility and grant revocation tests|
|AC-03-43|Reactivation does not restore revoked sessions.|PASS|Old reference absent after reactivation|
|AC-03-44|Account deletion request workflow implemented.|PASS|Request, pending restriction, duplicate denial and cancellation|
|AC-03-45|Sensitive audit logging verified.|PASS|Target correlation, log redaction and audit persistence|
|AC-03-46|Authentication UI consistent with Phase 02.|PASS|Shared site header, Figtree and responsive colour tokens|
|AC-03-47|Responsive browser checks completed.|PASS|Three engines at all five widths|
|AC-03-48|Accessibility smoke checks completed.|PASS|Chromium axe and keyboard smoke, manual review open|
|AC-03-49|SQLite identity verification completed.|PASS|SQLite 90 checks|
|AC-03-50|MySQL identity verification completed.|PASS|MySQL 90 checks|
|AC-03-51|MariaDB identity verification completed.|PASS|MariaDB 90 checks|
|AC-03-52|Existing public strict-engine checks retained.|PASS|31 kernel checks per strict engine|
|AC-03-53|Full applicable regression suite passes.|PASS|129 tests with 1,063 assertions and browser regressions|
|AC-03-54|Dependency audits and engineering checks reviewed.|PASS|Local validation, builds, static checks and both audits|
|AC-03-55|Security and privacy limitations documented.|PASS|Threat model and operations runbooks|
|AC-03-56|SRS traceability updated.|PASS|All 73 IDs retained in requirements-traceability.md|
|AC-03-57|Draft PR and actual evidence delivered.|PASS|Draft PR and attached CI evidence in delivery record|
|AC-03-58|No unauthorised changes to main.|PASS|Read-only baseline and feature-only delivery|
|AC-03-59|No production deployment or feature activation.|PASS|Local synthetic flags only, no deployment workflow|
|AC-03-60|Phase 04 and SSO remain unimplemented.|PASS|No Hub implementation or federation endpoint|

## P. Traceability

[All 73 SRS identifiers](requirements-traceability.md) retained. Unchanged SHA-256 for SRS v0.1 is 18262a9b330c764ef4376c64229810c4a2b8500eb06b1107f42ad39d5879ff6f. SP2-ODR-001 remains 0cc7b65cfca9e5d42814e22ab577a6a10e37462505dd382f878267b7aa1d74c4.

## Q–R. Open approvals and CI

Review [security assumptions](../security/authentication-threat-model.md), privileged recovery, private console controls, notification delivery, legal versions, retention, key custody and hosting. The delivery record on the draft PR supplies final commit-specific CI job durations and outcomes after the consolidated push. No manual dispatch or deployment jobs.

## S–U. Decision gates

|Decision|Verdict|
|---|---|
|Technical implementation|PASS for development|
|Independent technical review|Pending|
|Development merge|HOLD for independent review and explicit owner acceptance|
|Registration activation|NO-GO pending terms, legal approval, live mail, readiness and separate owner decision|
|Privileged administration|NO-GO pending resource policies, verification and provisioning authority|
|Production deployment|NO-GO pending operational, security, privacy, migration, recovery and hosting review|
|Phase 04|NO-GO until Phase 03 is accepted, merged, verified and separately authorised|
