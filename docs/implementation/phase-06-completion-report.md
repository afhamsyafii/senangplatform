# Phase 06 · Deterministic Senang Hub recommendations

## A. Executive verdict

Development implementation prepared for independent review. No automatic merge, owner acceptance of Phase 06 or production activation. The draft PR delivery record supplies post-publication evidence including AC-06-59.

## B. Repository baseline

Verified PR #5 was manually merged by afhamsyafii into main at 2e78fde12c9c33572d782eee74879d2cd29a517a. Its parents were ebcef1c0b6105f39b164a527cfd957ae946b051c and the reviewed 0ef0fbb5d32a8a26c369606b14a04fe878f8a213. Both the merge and reviewed head resolve to tree 105801d70e83c43a4ea079df5e2bd77e767e6ef6. No intervening code differences. Baseline run 49753787929 succeeded. Created feature/phase-06-recommendation-engine from verified origin/main. The first commit 8446c2a records [owner authority](../governance/decisions/SP2-ODR-004.md). The final code and lock revision is 063ca10. See the draft linked from the delivery message for the immutable documentation commit and remote run.

## C. Architecture

[Recommendations](../architecture/recommendation-engine.md) ranks published solution IDs from a transactional snapshot and hydrates bounded results through Marketplace. Existing verified destination, saved and history boundaries are unchanged. No service dependency or personal score persistence.

## D. Taxonomy

The [controlled vocabulary](../architecture/recommendation-taxonomy.md) retains seven interests and six industries. Versioned mappings point to existing products and exact slugs. All eight [real products](../content/application-recommendation-register.md) await approval. No assignments or featured status were seeded.

## E. Version governance

The [initial rule](../architecture/recommendation-rules.md) comes from the owner decision. Later versions require private authenticated proposal and separate activation against the expected pointer. The [procedure](../operations/recommendation-rule-management.md) describes inspection, retirement and recovery. [Permissions](../security/roles-permissions-matrix.md) leave legacy administration closed.

## F. Ranking

An interest match contributes 5 once, industry 3 once and featured 1. The maximum is 9. Sort by score descending, order ascending, lowercase UTF-8 binary name and numeric ID. Only genuine matches enter personalised lists. Inactive, unpublished, unroutable, saved, favourited, dismissed and invalid or retired mappings are excluded.

## G. Explanations

The first canonical overlapping interest, actual industry match and featured condition supply translated, escaped reasons. The overview shows one reason. Full cards explain each condition. No external access guarantee, percentage or behavioural inference.

## H. Dismissal and restoration

Duplicate dismissal is idempotent. Current-member restoration works individually and in bulk, including generic unavailable entries. A dismissal survives preference edits and rule changes until explicit restoration. Restoring does not override eligibility.

## I. Fallback

Without matches, including skip, missing inputs or opt-out, only eligible governed featured entries appear. With none the interface offers preference editing and catalogue discovery. No filler or invented selections.

## J. Dashboard and member interface

The dedicated page and overview share the verified Hub forms. The dashboard shows up to three suggestions independently of its recent rows and saved collections. Discovery suppresses repeated suggestions. Successful changes focus the status message. Personalisation changes preserve optional preferences and general access.

## K. Privacy and security

[Privacy boundary](../security/recommendation-privacy.md) and [route controls](../security/hub-access-control.md). Verified member grants, locked writes, actor-derived ownership, CSRF, fixed return targets, throttling, CSP, noindex and private responses remain. Restricted management requires password and fresh TOTP. Security audit findings in the inherited PHP lock were resolved with nine scoped dependency updates. Laravel remains 13.46.0.

## L. Database and concurrency

Three engines each passed 149 checks including populated upgrades, rollback, relationship constraints, mixed-case sorting and controlled interleavings. The 447 include 36 retained marketplace and 30 recommendation concurrency scenarios. Another 62 public HTTP requests ran on strict engines. No production data was used.

## M. Automated and browser verification

[Full report](../testing/phase-06-test-report.md) records 213 tests and 1,873 assertions, engineering commands, audit correction, local query measurements, browser results and limitations. Five widths across three engines. Automated accessibility smoke coverage only.

## N. Actual screenshots

[Overview](../testing/phase-06-screenshots/after-1440.png) · [Desktop](../testing/phase-06-screenshots/recommendations-1440.png) · [Mobile](../testing/phase-06-screenshots/recommendations-375.png) · [Dismissal](../testing/phase-06-screenshots/dismissed-375.png) · [Featured](../testing/phase-06-screenshots/featured-1440.png) · [Empty](../testing/phase-06-screenshots/no-suggestions-375.png) · [Index](../testing/phase-06-screenshots/)

## O. Individual development criteria

Pre-publication record. The draft PR body records final AC-06-59 and CI evidence after publication without altering the tested commit.

|ID|Criterion|Result|Evidence|
|---|---|---|---|
|AC-06-01|Owner-approved merged Phase 05A baseline verified.|PASS|Section B exact parents and reviewed tree|
|AC-06-02|Correct feature branch established.|PASS|Branch based directly on 2e78fde|
|AC-06-03|Existing SRS and governance records preserved.|PASS|Unchanged SRS and earlier decisions|
|AC-06-04|Approved Phase 06 decisions accurately recorded.|PASS|First branch commit 8446c2a|
|AC-06-05|Existing identity and marketplace functionality preserved.|PASS|Retained identity and marketplace suites|
|AC-06-06|Existing member preference identifiers reused.|PASS|MemberPreferences::OPTIONS validation|
|AC-06-07|Application taxonomy references existing solution identities.|PASS|Mapping FK and exact slug|
|AC-06-08|No unapproved real application metadata published.|PASS|No mapping backfill and local write refusal|
|AC-06-09|Valid interest relationships supported.|PASS|Canonical overlap and finance fixture|
|AC-06-10|Valid industry relationships supported.|PASS|Education industry fixture|
|AC-06-11|Controlled featured status supported.|PASS|Testing-only boolean flag and fallback|
|AC-06-12|Versioned recommendation rules implemented.|PASS|Original plus two pending versions on each engine|
|AC-06-13|Active rule consistency enforced.|PASS|State lock and stale activation race|
|AC-06-14|Unauthorised rule changes prevented.|PASS|Role, invalid OTP, replay and production denials|
|AC-06-15|Recommendation management cannot modify destination approvals.|PASS|Separate tables and registry_actions unchanged|
|AC-06-16|Approved interest weight implemented.|PASS|Single finance score 5|
|AC-06-17|Approved industry weight implemented.|PASS|Education alone scores 3|
|AC-06-18|Approved featured weight implemented.|PASS|Featured alone scores 1|
|AC-06-19|Duplicate interest matches handled according to approved semantics.|PASS|Two matches still score 5|
|AC-06-20|Combined scoring verified.|PASS|Combined score 9|
|AC-06-21|Deterministic ordering verified.|PASS|123-candidate ordered fixture|
|AC-06-22|Stable final tie-break verified.|PASS|Case-only ID ties on three engines|
|AC-06-23|Duplicate recommendations prevented.|PASS|Latest revision and unique solution join|
|AC-06-24|Inactive and unpublished applications excluded.|PASS|Status and slug changes withdraw matches|
|AC-06-25|Saved application policy applied.|PASS|Save and favourite both remove suggestions|
|AC-06-26|Invalid and retired taxonomy handled safely.|PASS|Unknown tag and retirement deny fallback|
|AC-06-27|Actual recommendation reasons displayed.|PASS|Translated full card explanations|
|AC-06-28|No invented preference matches.|PASS|Featured-only state has no personal reasons|
|AC-06-29|Missing preferences handled.|PASS|Absent row permits featured only|
|AC-06-30|Skipped onboarding handled.|PASS|Skipped setup fallback assertion|
|AC-06-31|Featured fallback functional.|PASS|Featured captures with opt-out|
|AC-06-32|No-eligible-application empty state functional.|PASS|No suggestions captures and Pest|
|AC-06-33|Preference changes affect subsequent results.|PASS|Edit, clear and snapshot tests|
|AC-06-34|Recommendation dismissal functional.|PASS|Current-member PUT and keyboard activation|
|AC-06-35|Unique dismissal relationship enforced.|PASS|Duplicate insert rejected on three engines|
|AC-06-36|Repeated dismissal idempotent.|PASS|Repeated PUT leaves one row|
|AC-06-37|Dismissed applications excluded.|PASS|No suggestions after dismissal|
|AC-06-38|Restoration functional.|PASS|Individual and bulk restore plus hidden restoration|
|AC-06-39|Cross-member dismissal access prevented.|PASS|Foreign input rejected and peer isolation|
|AC-06-40|Concurrent member mutations remain coherent.|PASS|Dismiss and restore interleavings|
|AC-06-41|Dedicated recommendations page functional.|PASS|GET Hub page and browser journeys|
|AC-06-42|Dashboard recommendation integration functional.|PASS|Three results and discovery deduplication|
|AC-06-43|Existing compact dashboard design preserved.|PASS|Paired previews and recent row assertions|
|AC-06-44|Existing save and favourite actions reused.|PASS|Existing forms and safe internal returns|
|AC-06-45|Accurate access labels and launch restrictions preserved.|PASS|Synthetic open and unavailable labels|
|AC-06-46|Preferences and recommendation navigation functional.|PASS|Sidebar, preferences, opt-out and intended login|
|AC-06-47|Responsive and accessible controls verified.|PASS|Width, focus, keyboard and axe checks|
|AC-06-48|Explicit approved preference inputs only.|PASS|Only explicit interest and industry with featured metadata|
|AC-06-49|No behavioural tracking or external AI service.|PASS|No remote calls and no launch rows on reads|
|AC-06-50|Applicable identity and session assurance enforced.|PASS|Seven member assurance denial cases|
|AC-06-51|Applicable CSRF, CSP and private caching verified.|PASS|All four writes reject missing CSRF and private GET headers tested|
|AC-06-52|No unauthorised staff provisioning or legacy administration activation.|PASS|Legacy denial and no real staff seeds|
|AC-06-53|SQLite verification passes.|PASS|SQLite 149 checks|
|AC-06-54|MySQL verification passes.|PASS|MySQL 149 plus 31 public|
|AC-06-55|MariaDB verification passes.|PASS|MariaDB 149 plus 31 public|
|AC-06-56|Existing applicable regression suites preserved and passed.|PASS|Baseline retained with former placeholder assertion updated|
|AC-06-57|Engineering, browser and accessibility verification completed.|PASS|Final engineering and browser evidence in test report|
|AC-06-58|Documentation and traceability updated accurately.|PASS|Matrix, operator guide and screenshots|
|AC-06-59|New draft pull request delivered.|PARTIAL|Publication follows this commit. See final draft delivery record|
|AC-06-60|No unauthorised activation, deployment or Phase 07 implementation.|PASS|Closed gates and feature-only diff|

## P. SRS traceability

[All 73 identifiers](requirements-traceability.md) and original priorities remain. HUB-07 is implemented for development. HUB-01, HUB-09, ADM-05 and UAT-05 retain their deferred portions. Original SP2-SRS-001 v0.1 SHA-256 is 18262a9b330c764ef4376c64229810c4a2b8500eb06b1107f42ad39d5879ff6f. The three earlier decisions have no diff against main.

## Q. CI resource consumption

Local checks precede publication. The PR delivery record supplies the GitHub Actions run number, attempts, job and elapsed time at the final SHA. Billing is unmeasured. Database, browser, workflow lint and history scan evidence is local.

## R. Remaining decisions

Real product mappings, order, featured selections, new weights or identifiers, staff provisioning, legal terms, privacy, deletion and operational retention require separate review. The test-only mapping gate remains closed elsewhere.

## S. Development merge recommendation

Hold until independent technical review, explicit owner acceptance and manual merge authority. Preserve the reviewed head.

## T. Production blockers

No production approval. Require hosting, isolation, recovery, credentials and key management, privacy, live email, accessibility and load verification. Existing registration, legacy administration, real launch, SSO, external processing, tracking and scheduled deletion restrictions remain.

## U. Phase 07 prerequisites

Verify the accepted manual merge, obtain fresh scope and authority, and approve administrative permission and content governance before extending private operations. Reuse version checks, audited changes and protected ownership. No Phase 07 implementation.
