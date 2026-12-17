# Current owner decisions for Phase 06

[SP2-ODR-004](../governance/decisions/SP2-ODR-004.md) accepts Phase 05 and 05A at 0ef0fbb, confirms PR #5 merge 2e78fde and authorises deterministic recommendations for development. [SP2-ODR-003](../governance/decisions/SP2-ODR-003.md) governs marketplace and launcher decisions. Real mappings and featured status require separate authority. Earlier decisions follow.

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

## Phase 04 development authorisation

In “OWNER ACCEPTANCE — PHASE 03 & PHASE 03A” the owner formally accepted b545b8633bf4d3ad684bc459afc3d161dfa734b8 and the documented operational dependencies for continued development. The owner authorised manual merge of PR #3 and Phase 04 after verification. GitHub records afhamsyafii merging that head into a3d04c1a590585f9d795bd84fafc4d786b542d0d at 7363c48d60366257da7b9f29c046b158968805ec. Its tree matches the reviewed head. No intervening changes. Feature branch feature/phase-04-senang-hub starts there.

Development only. Preserve SP2-ODR-001, SP2-ODR-002, SRS v0.1 and approved controls. Registration, live identity email, real staff provisioning, legacy administration, tracking, application launching, external SSO and production deployment remain unauthorised. Stop at a new draft PR for independent review and owner acceptance.

## Phase 05 development authorisation · 16 December 2026

[SP2-ODR-003](../governance/decisions/SP2-ODR-003.md) records owner acceptance of Phase 04 at 0c54897a782cfa933251203208b953e5578b50b5. GitHub confirms afhamsyafii manually merged PR #4 into 7363c48d60366257da7b9f29c046b158968805ec as ebcef1c0b6105f39b164a527cfd957ae946b051c. Both parents verified. The tree is identical to the accepted head, with no intervening changes. SRS and both earlier decisions retain their approved checksums. Created feature/phase-05-application-marketplace from this baseline. Independent approvals remain mandatory. Synthetic verification only. No real launch, production deployment or Phase 06.
