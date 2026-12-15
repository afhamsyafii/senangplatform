# Phase 03 owner register

[SP2-ODR-002](../governance/decisions/SP2-ODR-002.md) records acceptance of Phase 02 and 02A at a3d04c1a590585f9d795bd84fafc4d786b542d0d and authorises central identity development. The [policy](../governance/identity-policy.md) distinguishes approved settings from implementation choices. Independent review, acceptance, legal versions, retention, live mail and hosting remain open. No production activation.

# Current owner decisions

[SP2-ODR-001](../governance/decisions/SP2-ODR-001.md) supersedes the pending decisions below for development. SRS v0.1, names, architecture, isolation and access restrictions are confirmed. The earlier record follows for history.

# Decision requests • 15 December 2026

No owner approval is implied by a passing check. SP2-SRS-001 v0.1 remains “Draft for owner approval” despite the original assignment describing it as approved. SHA-256 18262a9b330c764ef4376c64229810c4a2b8500eb06b1107f42ad39d5879ff6f. Preserve the document until a separately approved revision.

|Decision owner|Technical position|Outstanding approval|
|---|---|---|
|Product|Existing website with safe rendering, provisional Senang Platform, Senang Hub and Senang ID names|Confirm branding versus Digital@GC, SRS status and scope before Phase 02. No marketplace, SSO, launch, new identity lifecycle or deployment.|
|Identity|PUBLIC_REGISTRATION defaults false. Existing logins endure. Verification routes alone confer no membership.|Confirm release policy, terms, identity migration and recovery requirements.|
|Operations and security|All staff access blocked. No exceptions or tracking.|Explicitly accept a non-deployable foundation before merge. Keep the current operational portal until a separately tested replacement is authorised.|
|Product and independent security reviewer|No approved software destinations. No provider trust.|Confirm official providers, exact website, CTA, support, registration and login URLs separately. Resolve Brain. Require independent version approval or audited manual gate.|
|Privacy|No automatic cleanup.|Review purposes, processors and transfer rules. Proposed launch 90 days, audit 365 days, support 12 months after closure and backups 30 days.|
|Hosting|Representative engines passed only.|Confirm deployed revision, schema and PHP, patch window, HTTPS/proxies, private storage, upload execution denial, CAPTCHA, SMTP, workers, restore, monitoring and incident owners. See deployment checklist.|

## Phase 01B review

**Confirmed scope** covers the Laravel 13 development upgrade, isolated verification and draft PR update. No product policy, SRS revision, merge or release approval is recorded.

**Recommendations awaiting decision**

- Use Senang Platform as the brand, Senang Hub for the registered-user workspace and Senang ID for the future identity service.
- Retain a modular monolith on Laravel 13 and PHP 8.4. Confirm hosting compatibility and the patch owner.
- Keep public registration disabled until Phase 03 review. Keep all administrative routes locked and the production website unchanged. Confirm staff continuity and [external deployment isolation](../operations/deployment.md) before a development merge.
- Verify and approve each application destination explicitly. Keep visitor tracking and SSO disabled. Decide privacy, retention and operational policies separately.
