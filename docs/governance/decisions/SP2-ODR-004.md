# SP2-ODR-004 — Owner Decision Record

**Project** Senang Platform 2.0
**Subject** Phase 05 and Phase 05A acceptance and Phase 06 development authorisation
**Date** 17 December 2026
**Decision authority** Project Owner

## 1. Previous phase acceptance

I formally accept Phase 05 — Application Marketplace and Phase 05A — Security and UX Refinement at the independently reviewed commit `0ef0fbb5d32a8a26c369606b14a04fe878f8a213`.

I acknowledge the documented verification results, accessibility testing limitations and isolated Firefox rerun.

I confirm that PR #5 was manually merged and accept the verified main baseline `2e78fde12c9c33572d782eee74879d2cd29a517a`.

## 2. Approved recommendation policies

I approve the following policies under SP2-ODR-004:

- Deterministic, explainable rule-based recommendation engine.
- Interest match: +5, counted once per application.
- Industry match: +3, counted once per application.
- Featured application: +1.
- Maximum recommendation score: 9.
- Deterministic ranking by descending score, ascending display order, application name and stable application ID.
- Reuse the existing Phase 04 preference taxonomy.
- Exclude saved, favourited, inactive, unpublished and dismissed applications.
- Permit discovery recommendations for published applications awaiting destination verification, while enforcing all existing launch restrictions.
- Persist dismissals until explicitly restored by the member.
- Permit individual restoration and restoration of all dismissals belonging to the authenticated member.
- Provide member-controlled personalisation opt-out.
- Use governed featured applications as the fallback, followed by an honest empty state.
- Prohibit behavioural profiling, launch-history-based scoring, sensitive-data inference and external AI processing.
- Restrict taxonomy and rule management to authorised development CLI operations protected by MFA and explicit permissions.
- Require separate owner approval for real application mappings and featured selections.

## 3. Development authorisation

I authorise the complete Phase 06 — Recommendation Engine development implementation in accordance with the previously supplied Phase 06 specification.

Create the feature branch `feature/phase-06-recommendation-engine`.

Record this owner decision as SP2-ODR-004 before implementation begins.

Preserve the original SRS, all previous owner decision records, existing traceability identifiers and previously accepted functionality.

Complete all required implementation, security verification, regression testing, responsive interface verification, documentation and acceptance criteria.

Deliver the completed implementation through a new draft pull request targeting main.

## 4. Restrictions

This authorisation does not permit:

- Automatic merging.
- Production deployment.
- Real external application launching.
- Real application mapping activation without separate approval.
- SSO or external identity integration activation.
- Visitor tracking or behavioural profiling.
- Modification of previously approved security and privacy policies.
- Phase 07 implementation.

All previously established activation restrictions remain in force.

Stop at the independent technical review boundary and provide the complete verification and closeout report.

**Phase 06 development: AUTHORISED.**

**Production deployment: NO-GO.**
