# OWNER ACCEPTANCE & DEVELOPMENT AUTHORISATION
## SP2-ODR-003 — Application Marketplace, Registry & Secure Launcher

**Approval date:** 16 December 2026
**Project:** Senang Platform 2.0
**Repository:** afhamsyafii/senangplatform
**Approved specification:** SP2-SRS-001 v0.1

---

## 1. Formal Phase 04 acceptance

I formally accept Phase 04 — Senang Hub User Portal & Dashboard, including its technical implementation, visual design, responsive workspace, optional onboarding, personal preferences, application discovery and central identity integration.

The independently reviewed implementation is:

- Pull request: https://github.com/afhamsyafii/senangplatform/pull/4
- Feature branch: `feature/phase-04-senang-hub`
- Reviewed final commit: `0c54897a782cfa933251203208b953e5578b50b5`
- Previous main baseline: `7363c48d60366257da7b9f29c046b158968805ec`
- Successful CI run: `49690432347`

I accept the documented development verification results:

- 50/50 Phase 04 acceptance criteria.
- 151 automated tests.
- 1,324 assertions.
- 303 database integrity and concurrency checks across SQLite, MySQL and MariaDB.
- 62 additional strict-engine public HTTP checks.
- Chromium, Firefox and WebKit browser verification.
- Accessibility smoke testing.
- Preservation of all 73 SRS traceability identifiers.

I acknowledge the documented verification limitations and remaining production prerequisites.

Phase 04 is accepted for continued development. No separate Phase 04A remediation phase is required.

## 2. Development merge authorisation

I authorise the manual owner-controlled development merge of PR #4 into main.

My previous confirmation that main cannot automatically deploy to production remains applicable.

Do not automatically merge PR #4.

Before Phase 05 implementation:

1. Verify that I have manually merged PR #4.
2. Identify the actual resulting main commit.
3. Confirm preservation of the independently reviewed Phase 04 implementation tree.
4. Inspect any intervening owner changes.
5. Confirm the approved SRS and governance records remain intact.
6. Create the authorised Phase 05 feature branch from verified main.

If the manual merge prerequisite has not been satisfied, stop before implementation.

## 3. Approved Phase 05 owner decisions

The following seven decisions are explicitly approved under SP2-ODR-003.

### ODR-003-01 — Registry architecture

**APPROVED**

Extend the existing Solutions records and their application identities.

Preserve existing primary keys, catalogue data, slugs, features, pricing plans and tutorials.

Do not create a duplicate application catalogue.

Introduce justified additive metadata and relationships for providers, access methods, destination versions, saved applications and launch events.

### ODR-003-02 — Independent destination approval

**APPROVED**

Require an independent approver for application destination proposals.

The proposing actor must not approve their own proposal.

No silent self-approval exception is authorised.

If an independent approver is unavailable, retain the destination activation blocker.

Any alternative single-owner approval procedure requires separate explicit owner approval.

### ODR-003-03 — Application launch behaviour

**APPROVED**

Open approved external application destinations in the current browser tab.

Use a protected POST request followed by an HTTP 303 redirect.

Resolve the destination server-side using the current approved application version.

Require applicable authentication, verified membership, MFA assurance, session validity, application availability, CSRF protection and launch activation policy.

Never accept an arbitrary user-supplied external destination.

New-tab launch preferences are deferred.

### ODR-003-04 — Saved and favourite application behaviour

**APPROVED**

Implement the following semantics:

- Saving an application adds it to My Applications.
- Favouriting an application automatically saves it.
- Unfavouriting an application preserves its saved status.
- Removing a saved application also removes its favourite status.

All operations must be idempotent, ownership-scoped and protected against concurrent inconsistencies.

Saved or favourite status does not represent an external account, subscription, installation or entitlement.

### ODR-003-05 — Launch history semantics

**APPROVED**

Record application redirect requests and their actual outcomes.

Do not interpret an issued redirect as a successful external login.

Use accurate terminology such as Launch Requested or Redirect Issued.

Do not invent external authentication status, session duration or application usage statistics.

External software providers remain responsible for their own authentication.

### ODR-003-06 — Launch history privacy

**APPROVED**

Allow members to clear their own visible launch history.

Preserve restricted security audit evidence and application destination approval history.

Document the selected history-clearing architecture and its privacy implications.

Do not activate automatic retention deletion.

The proposed 90-day launch history retention period remains subject to separate approval.

### ODR-003-07 — Activation restrictions

**APPROVED**

Keep all real external application destinations and production deployment disabled until separately authorised.

Synthetic approved destinations may be used for isolated development verification.

Observed legacy product URLs do not constitute approved destinations.

Do not resolve conflicting Senang Brain destinations by guessing.

## 4. Phase 05 implementation authorisation

I hereby authorise:

**Phase 05 — Application Marketplace, Registry & Secure Launcher**

Authorised feature branch:

`feature/phase-05-application-marketplace`

Follow the complete previously issued Phase 05 implementation specification, including all 60 acceptance criteria.

Implement:

- Application registry metadata.
- Versioned application destinations.
- Independent destination approval.
- Provider and access-type filtering.
- My Applications.
- Saved applications.
- Favourites.
- Secure managed application launching.
- Recently Accessed.
- Member-controlled history clearing.
- Updated Senang Hub dashboard and navigation.
- Applicable security, database, concurrency and browser verification.

Preserve the existing Phase 04 visual direction.

Incorporate the recommended incremental usability refinements where appropriate without undertaking an unrelated redesign.

## 5. Governance documentation

Record this approval in:

`docs/governance/decisions/SP2-ODR-003.md`

Update the relevant:

- Owner decision register.
- Application registry architecture.
- Destination approval policy.
- Launcher threat model.
- Hub access-control documentation.
- Implementation roadmap.
- Requirements traceability matrix.
- Application destination register.
- AGENTS.md, where necessary.

Preserve SP2-ODR-001, SP2-ODR-002, the original approved SRS v0.1 checksum and all 73 traceability identifiers.

Distinguish approved owner decisions from proposed engineering choices and unapproved operational policies.

## 6. Continuing restrictions

The following remain disabled or unauthorised:

- Public registration activation.
- Live identity email delivery.
- Real privileged account provisioning.
- Legacy administration activation.
- Unapproved real external application destinations.
- Real managed application launch activation.
- External account linking.
- External credential collection.
- Automatic external login.
- External SSO.
- Subscription synchronisation.
- Payment processing.
- Visitor tracking.
- Automatic retention deletion.
- Phase 06 implementation.
- Automatic pull request merging.
- Production deployment.

Legal policies, privacy approval, retention periods, hosting compatibility, operational recovery and real destination verification remain subject to separate approval.

## 7. Delivery requirements

Perform comprehensive local verification before pushing.

Preserve the existing 151-test, 1,324-assertion baseline, 303 database checks and 62 additional strict-engine public HTTP checks.

Extend verification to cover the actual Phase 05 functionality and security boundaries.

Use a clean formatting verification cache to avoid repeating the Phase 04 CI formatting issue.

Deliver the implementation as a new draft pull request targeting main.

Report the actual:

- Base commit.
- Final implementation commit.
- Pull request number and URL.
- CI runs and resource consumption.
- Automated and concurrent test results.
- Three-engine database results.
- Browser screenshots.
- All 60 Phase 05 acceptance criteria.
- Remaining activation blockers.

Do not merge, automatically mark the PR ready for review or deploy.

Stop following Phase 05 completion for independent technical review and explicit owner acceptance.

---

**Phase 04 acceptance: APPROVED.**

**SP2-ODR-003: APPROVED.**

**Manual development merge: AUTHORISED.**

**Phase 05 development implementation: GO following verified manual merge.**

**Real application launch activation: NO-GO.**

**Production deployment: NO-GO.**