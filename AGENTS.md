# Phase 06

[SP2-ODR-004](docs/governance/decisions/SP2-ODR-004.md) accepts Phase 05 and 05A and authorises recommendation development on 2e78fde. Preserve all four records, SRS v0.1 and the [privacy boundary](docs/security/recommendation-privacy.md). Reuse MemberPreferences and PublicCatalogue. Keep real mappings and featured selections closed. Restrict operations to the [private procedure](docs/operations/recommendation-rule-management.md) with synthetic fixtures. Use [guarded checks](docs/testing/phase-06-test-report.md). No behavioural scoring, automatic retention, external processing, real activation, automatic merge, production deployment or Phase 07. Stop at independent draft review. Historical instructions follow.

# Phase 05

[SP2-ODR-003](docs/governance/decisions/SP2-ODR-003.md) supersedes the Phase 04 stop for marketplace development only. Preserve SP2-SRS-001 v0.1 and all three decisions. Follow the [registry policy](docs/security/destination-approval.md) and [verification guide](docs/testing/phase-05-test-report.md). Use disposable identities and synthetic destinations only. Never promote observed URLs or bypass independent review. No production, real launch, live identity email, privileged provisioning, public registration, legacy administration, SSO, tracking or automatic retention. Stop at independent draft review. No automatic merge or Phase 06. Earlier phase instructions follow.

# Phase 04

[Owner acceptance](docs/assessment/owner-decisions.md) supersedes the Phase 03 stop for Hub development only. Start from the verified PR #3 merge 7363c48. Follow the [Hub boundary](docs/security/hub-access-control.md) and [verification guide](docs/testing/phase-04-test-report.md). Keep encrypted JSON sessions, approved identity controls and PublicCatalogue. Preserve both decision records and SRS v0.1. Only disposable synthetic data. Keep registration, live mail, real staff, legacy admin, tracking, launch, SSO and production closed. Stop at draft review. No merge or Phase 05 without explicit approval. Earlier phase guidance follows.

# Phase 03

[SP2-ODR-002](docs/governance/decisions/SP2-ODR-002.md) approves development identity work and supersedes the Phase 02 stop and PHP session continuity instruction for this transition. Preserve the approved SRS and SP2-ODR-001. Use disposable fixtures, encrypted JSON sessions, array mail and the guarded database wrapper. Read the identity policy and migration plan. Keep registration off, legacy admin denied and production untouched. Stop at a draft PR for independent review and explicit acceptance. No real privileged provisioning, Phase 04, SSO, tracking, deployment or automatic merging. Historical guidance follows.

# Phase 02

[SP2-ODR-001](docs/governance/decisions/SP2-ODR-001.md) supersedes the historical Phase 01 stop and confirms main isolation. SRS v0.1 is approved for development. Keep the historic text intact. Reuse solutions and public visibility rules. Never infer destination approval. No Phase 03, merge or deployment without explicit approval.

# Senang engineering rules

Read docs/SRS.md (SP2-SRS-001 v0.1), docs/implementation/roadmap.md and the relevant ADRs first. Preserve the specification. Record conflicting evidence and propose amendments separately for owner approval. Phase 01 stops at foundation. Obtain explicit approval before subsequent phases, architecture changes, enabling admin, changing destinations, merging or deploying.

Use the existing checkout and a focused feature branch from verified main. Preserve user edits. No direct main changes, force pushes, production access or automated deployment. Use small conventional commits and a draft PR with evidence and limitations.

Follow PSR-12, Laravel Pint, typed focused methods, Blade components with escaped translated labels, modular JS and accessible responsive tokens. Keep controllers thin. Put validation in requests, permission checks in gates/policies, multi-write transactions in application services and reusable rules in domains. Avoid speculative layers. Never accept role or redirect input as authority. Keep admin closed until MFA and policies pass. Never collect external credentials, cookies, tokens or sensitive provider records. SSO needs separate approval and sandbox evidence.

Never commit secrets, user data or logs. Preserve existing migrations and data. No destructive operations outside a fresh disposable test database. Verify target and backups before schema changes. Never run the full legacy rollback on shared data. Use synthetic fixtures and the README checks, including build, audits, scoped static analysis, formatting and Pest. Test denials, error paths and migration reversibility. For UI changes check keyboard, focus, reduced motion and 320–1440 px. Update traceability, decisions and test evidence with changes.

## Phase 01A

Review docs/assessment/owner-decisions.md and docs/security/phase-01a-security-review.md. Keep registration off by default, admin denied and tracking detached. Require EditorialHtml for stored markup and Destination for links, assets and tutorials. No script interpolation, user HTML sinks or bulk content rewriting. Preserve migration IDs and require schema comparisons before any historical correction. Run tests/Database/verify.sh only as supplied against its own disposable targets. Never run verify.php directly. Verify the three browser engines and scan tracked history with redaction before submission. Do not enable roles or memberships without a prior deletion-policy gate. Keep the PR draft pending explicit approval.

## Phase 01B

Use Laravel 13 on PHP 8.4 with Pest 4 and the committed locks. Follow [upgrade evidence](docs/testing/phase-01b-test-report.md). Preserve PHP session encoding and cache object restrictions. Review session continuity before changing any related settings. Require owner confirmation of external deployment isolation before merging. Keep production unchanged.
