# Phase 05A closeout

## A. Executive verdict

Development amendment ready for independent technical review. Hold merge and activation. Production remains NO-GO.

## B. Baseline and delivery

Verified main ebcef1c0b6105f39b164a527cfd957ae946b051c, clean feature/phase-05-application-marketplace at ea86387e2480ca496aac4b68d29d4b00026ade20 and [successful baseline run](https://github.com/afhamsyafii/senangplatform/actions/runs/49744746798). [Draft PR #5](https://github.com/afhamsyafii/senangplatform/pull/5) records the final amended SHA and CI evidence after this report is committed. Implementation and test tip is 33ec457. No new PR or merge.

## C. Findings and corrections

|Finding|Cause and change|Evidence|
|---|---|---|
|R05A-01|Catalogue joins relied on approved status while only launch checked the seal. Registry and Marketplace now verify prior to selection and display.|Three-engine mutations, six member pages and mixed pagination|
|R05A-02|Identity decisions lacked application context after clearing. Audit::launch adds independent numeric snapshots in the launch transaction.|Exact fields, populated upgrade and concurrent clear|
|R05A-03|Repeated full cards left unused columns. Overview now pairs compact collections, separates recent rows and removes inherited public padding.|Desktop and mobile captures below|
|R05A-04|Launch policy, session and publication checks must hold together after the amendment. The resolver shares review verification and keeps stricter dispatch requirements.|Full regressions, non-testing denial, persistence failures and races|

## D. Metadata verification

[Registry design](../architecture/application-registry.md) details actor evidence, current ownership, schema, digest and HMAC checks. Current published approvals are verified in batches of 100. Directory options and SQL membership precede pagination. Work grows with approved pointers and matching ID sets. No cache survives a request. Display cannot override activation, published status, current pointer, testing gate, canonical fixed HTTPS destination or product allowlist. [Key recovery](../operations/application-emergency-disable.md) preserves evidence and requires fresh review.

## E. Restricted audit

[Launch decisions](../architecture/application-launcher.md) retain member actor and target, fixed event and outcome, UTC time and known internal application and reviewed version references. Unknown references are null. The closed schema excludes URLs, request bodies, client identifiers and credentials. Member clearing affects only own launch_events. No restricted reader or purge was added. Associations remain sensitive and retention awaits approval.

## F. Dashboard

Compare the [original](../testing/phase-05-screenshots/workspace-1440.png) with [desktop](../testing/phase-05a-screenshots/workspace-1440.png), [mobile](../testing/phase-05a-screenshots/workspace-375.png), [long names](../testing/phase-05a-screenshots/multiple-favourites-375.png) and [all states](../testing/phase-05a-screenshots/). Favourite tiles and other saved previews share the protected launch form with dedicated pages. Activity rows describe only the latest issued redirect. No scoring or personalised ranking was added.

## G. Automated and database verification

[Commands, versions, exits and limitations](../testing/phase-05a-test-report.md). 190 Pest tests, 1,654 assertions, 405 database checks across three engines and 62 separate strict public requests passed. Build, framework migration cycle, static checks, lint and dependency audits passed.

## H. Concurrency

The 405 include 36 marketplace scenarios. Identity and preference races also passed. Clearing before a paused launch removes earlier personal events, retains restricted evidence and allows the later committed event. Revocation, suspension or unpublication before resolution prevents dispatch.

## I. Browser and accessibility

Chromium, Firefox and WebKit passed final Hub, public and identity runs. One initial Firefox public request failed and passed on isolated rerun. Five responsive widths, keyboard checks and sampled Chromium axe checks passed. No formal accessibility certification.

## J. Amendment criteria

|ID|Requirement|Result|Evidence|
|---|---|---|---|
|AC-05A-01|Repository baseline verified.|PASS|Base, head, draft and prior run verified in B|
|AC-05A-02|Existing marketplace architecture preserved.|PASS|Solutions identities and composite ownership checks|
|AC-05A-03|Approval integrity separated appropriately from launch activation.|PASS|Registry::reviewed and Registry::target|
|AC-05A-04|Valid reviewed metadata remains available with launching disabled.|PASS|Gate-off projection on all engines|
|AC-05A-05|Invalidated metadata cannot appear as trusted provider information.|PASS|Provider mutation across six member views|
|AC-05A-06|Invalidated metadata cannot appear as trusted access information.|PASS|Access mutation and unknown fallback|
|AC-05A-07|Provider and access filters remain accurate.|PASS|Independent and combined filters in MarketplaceTest|
|AC-05A-08|Filtering, counts and pagination remain coherent.|PASS|13 matches split 12 and 1 after invalidation|
|AC-05A-09|Pending and revoked proposals remain restricted.|PASS|Pending and revoked fixtures on all engines|
|AC-05A-10|Existing fail-closed launch behaviour preserved.|PASS|Local environment denial and stale version tests|
|AC-05A-11|Minimal restricted launch audit context implemented.|PASS|Audit::launch typed fields|
|AC-05A-12|Personal history clearing preserves required security evidence.|PASS|Confirmed clear and three surviving decisions|
|AC-05A-13|Audit redaction verified.|PASS|Exact allowed columns and values asserted|
|AC-05A-14|Required evidence persistence failures prevent launching.|PASS|Two SQLite insert failures suppress Location|
|AC-05A-15|Concurrent launch and history clearing remain coherent.|PASS|Barrier-controlled clear before launch on each engine|
|AC-05A-16|Compact dashboard components implemented.|PASS|Shared preview and launch Blade components|
|AC-05A-17|Desktop dashboard space utilisation improved.|PASS|Workspace and multiple-favourites desktop captures|
|AC-05A-18|Mobile dashboard and accessibility checks pass.|PASS|Five widths, focus checks and sampled axe|
|AC-05A-19|SQLite verification passes.|PASS|135 database checks|
|AC-05A-20|MySQL verification passes.|PASS|135 database checks and 31 public requests|
|AC-05A-21|MariaDB verification passes.|PASS|135 database checks and 31 public requests|
|AC-05A-22|Existing identity and public regressions pass.|PASS|Full Pest and final six identity and public runs|
|AC-05A-23|Governance records and SRS checksum preserved.|PASS|No changes against reviewed head|
|AC-05A-24|Traceability and operational limitations updated.|PASS|73 identifiers and recovery procedure|
|AC-05A-25|Existing Draft PR #5 remains unmerged.|PASS|GitHub draft status and unchanged base|
|AC-05A-26|No unauthorised feature activation, production deployment or Phase 06 implementation.|PASS|Feature branch scope and disabled gates|

## K. Original Phase 05 reassessment

The retained regression suites, unchanged governance evidence and current draft delivery support the following development results. These do not constitute owner acceptance.

|ID|Requirement|Result|Evidence|
|---|---|---|---|
|AC-05-01|Owner-approved Phase 04 baseline verified.|PASS|Owner approval, PR #4 parents and tree|
|AC-05-02|Correct feature branch established.|PASS|Branch from ebcef1c|
|AC-05-03|SRS and governance records preserved.|PASS|Section B checksums and unchanged decisions|
|AC-05-04|Existing public and identity functionality preserved.|PASS|Pest and six public and identity browser runs|
|AC-05-05|Existing application identities preserved.|PASS|Legacy snapshot comparison on three engines|
|AC-05-06|Registry metadata architecture justified.|PASS|Additive relationships in registry architecture|
|AC-05-07|Provider metadata does not contain invented claims.|PASS|No provider backfill or inferred ownership|
|AC-05-08|Destination versions implemented.|PASS|Version ID, proposal, issuer and decision history|
|AC-05-09|Pending versions cannot activate automatically.|PASS|Pending replacement isolation test|
|AC-05-10|Approval binds exact reviewed destination.|PASS|Actor-bound digests and seal before publication and launch|
|AC-05-11|Self-approval prevented.|PASS|Different reviewer required even for super administrators|
|AC-05-12|Revoked versions cannot launch.|PASS|Revocation before launch commit denied|
|AC-05-13|Legacy administration remains locked.|PASS|Admin denial browser and Pest checks|
|AC-05-14|Registry changes appropriately audited.|PASS|Registry actions and restricted identity audit|
|AC-05-15|Existing search and pagination preserved.|PASS|Hub literal filters, sorting and page regression|
|AC-05-16|Provider filtering implemented within reliable data scope.|PASS|Verified provider options and mixed pages|
|AC-05-17|Access-type filtering implemented within reliable data scope.|PASS|Changed access excluded before count|
|AC-05-18|Unknown metadata handled accurately.|PASS|Unknown complement on three engines|
|AC-05-19|Unpublished application details excluded.|PASS|Hidden product, provider and history assertions|
|AC-05-20|Save action functional.|PASS|Save PUT and browser library|
|AC-05-21|Remove action functional.|PASS|Owner-only removal including unavailable item|
|AC-05-22|Favourite action functional.|PASS|Explicit star also saves|
|AC-05-23|Unfavourite action functional.|PASS|Unstar preserves relationship|
|AC-05-24|Unique member/application relationship enforced.|PASS|Database primary key and duplicate rejection|
|AC-05-25|Idempotent operations verified.|PASS|Repeated save, star and delete|
|AC-05-26|Cross-account access prevented.|PASS|Foreign owner injection denied|
|AC-05-27|Concurrent preference conflicts handled coherently.|PASS|Three collection race cases per engine|
|AC-05-28|Managed launch endpoint uses POST.|PASS|Protected numeric POST and GET denial|
|AC-05-29|CSRF protection verified.|PASS|Six mutation CSRF checks|
|AC-05-30|Current identity assurance enforced.|PASS|Grant, MFA, idle expiry and suspension cases|
|AC-05-31|User-supplied destination rejected.|PASS|Rejected URL and query injection|
|AC-05-32|Exact canonical HTTPS validation enforced.|PASS|Canonical grammar cases and exact product policy|
|AC-05-33|Approved synthetic destination redirects with HTTP 303.|PASS|Three-engine 303 and local TLS receipt|
|AC-05-34|Unapproved and disabled destinations fail closed.|PASS|Gate, lifecycle and empty allowlist denials|
|AC-05-35|Revoked and stale approvals fail closed.|PASS|Stale ID, changed evidence and revoked approval|
|AC-05-36|Concurrent launch and revocation boundaries verified.|PASS|Interleaved session, publication and approval tests|
|AC-05-37|Launch recording failure cannot silently redirect.|PASS|Event and audit insert failure rollback|
|AC-05-38|No external authentication or credential collection.|PASS|No credentials or provider login, receipt rejects cookies|
|AC-05-39|Real application launch activation remains disabled.|PASS|Testing-only fixed fixture, default gate off|
|AC-05-40|Launch events accurately recorded.|PASS|Committed event and decision audit|
|AC-05-41|History scoped to current member.|PASS|Owner and peer history isolation|
|AC-05-42|Recent applications correctly grouped.|PASS|Latest event aggregation with visible application join|
|AC-05-43|Clear-history action functional.|PASS|Confirmation, scoped delete and launch race|
|AC-05-44|Restricted audit history preserved.|PASS|Independent restricted ID snapshots survive clearing|
|AC-05-45|No false external login claims.|PASS|Redirect issued language and disclosure|
|AC-05-46|My Applications interface functional.|PASS|Browser library and empty state|
|AC-05-47|Favourites interface functional.|PASS|Filtered favourites and removal|
|AC-05-48|Recently Accessed interface functional.|PASS|History and clear-confirm captures|
|AC-05-49|Dashboard uses actual saved and launch data.|PASS|Paired persisted collections and latest redirect rows|
|AC-05-50|Responsive and accessible controls verified.|PASS|Three engines plus limited axe and keyboard smoke|
|AC-05-51|SQLite verification passes.|PASS|SQLite 135 checks|
|AC-05-52|MySQL verification passes.|PASS|MySQL 135 checks|
|AC-05-53|MariaDB verification passes.|PASS|MariaDB 135 checks|
|AC-05-54|Existing strict-engine public checks retained.|PASS|Two sets of 31 public kernel requests|
|AC-05-55|Complete applicable regression suite passes.|PASS|190 Pest cases and nine final browser suites|
|AC-05-56|Engineering and dependency checks reviewed.|PASS|Clean Pint, PHPStan, build, audits and workflow|
|AC-05-57|Actual browser evidence supplied.|PASS|47 indexed Chromium captures|
|AC-05-58|Traceability and architecture documentation updated.|PASS|73 original IDs plus architecture and policy guides|
|AC-05-59|New draft pull request delivered.|PASS|Draft PR #5 verified after publication on reviewed head ea86387|
|AC-05-60|No production deployment, automatic merge or Phase 06 implementation.|PASS|Feature branch only and later modules deferred|

## L. Traceability

[Matrix](requirements-traceability.md) retains all 73 IDs and priority assignments. SP2-SRS-001 v0.1 SHA-256 remains 18262a9b330c764ef4376c64229810c4a2b8500eb06b1107f42ad39d5879ff6f. No difference from ea86387 in SRS, SP2-ODR-001 through 003 or workflows.

## M. CI resource accounting

The [draft delivery record](https://github.com/afhamsyafii/senangplatform/pull/5) reports the remote run, job count, attempts and elapsed time against the final SHA. Hosted billing is unmeasured. Browser and multi-engine checks run locally.

## N. Remaining activation blockers

All real destinations remain unavailable. Resolve provider ownership and conflicting observations, independent review, exact activation authority, staff and key operations, privacy, retention, recovery, hosting and live mail decisions separately. Public registration, real provisioning, legacy administration, tracking, SSO and deployment remain closed.

## O. Merge recommendation

Hold for independent technical review and explicit owner acceptance. Only a separately authorised manual development merge should follow.

## P. Phase 06 prerequisites

Verify the accepted merge and obtain explicit next-phase scope and approval. Resolve applicable data use and privacy decisions before implementing any personalised behaviour. No Phase 06 work is included.
