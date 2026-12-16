# Phase 03A · identity security closeout

## A–B. Verdict and baseline

Technical implementation passes development verification. Return to independent review. Owner acceptance and development merge remain pending.

The working tree was clean. GitHub confirmed draft PR #3 open and unmerged, main at a3d04c1a590585f9d795bd84fafc4d786b542d0d and reviewed head bf78c7e5cf147d987fbd4b49b7b6d048319f314e matching local HEAD. Run 49495959301 succeeded. No intervening owner commits or review edits were found. Continued feature/phase-03-central-authentication without rewriting history. The locally tested code is fc5d986d4a8bf196995a2b0feb7988089c50394b. The [PR delivery record](https://github.com/afhamsyafii/senangplatform/pull/3) identifies the final documentation commit and actual CI checkout.

## C–I. Findings, corrections and limits

|Finding|Reviewed source and cause|Correction and evidence|Residual dependency|
|---|---|---|---|
|R03A-01 PASS|RegisteredUserController logged in a newly inserted user and returned a distinct duplicate error.|Equal guest acknowledgement, shared hash cost and timing floor. Unique registration worker, duplicate and suspended account tests.|Observable latency remains possible. Require controlled staging review before release.|
|R03A-02 PASS|ProfileController::replace committed on GET, exposing a change to automated link visits.|Signed preview, explicit form token even on same-origin requests, password at submission, assurance and locked digest, signature and uniqueness recheck. Conflicting and repeated confirmations tested.|Expired proof can leave one inert pending address. Approve eventual cleanup and redact URL logs.|
|R03A-03 PASS|AuthenticatedSessionController and Administration checked the limiter separately from incrementing it.|Transactional Attempts and IdentityBudget reserve before work. Per-engine 5 of 7 checks for primary, MFA and operators.|Shared writer, memory capacity and reliable clocks require host verification.|
|R03A-04 PASS|Header only checked the guard. SQLite scanned and sorted grants.|Header validates active access, SQLite index follows measured plan, scoped cleanup defaults to preview. Revocation and expiry tests passed.|No production cleanup, capacity guarantee or retention authority.|
|R03A-05 PASS|Recovery sign-in lacked guidance on subsequent TOTP requirements.|Account notice and tested denial of recovery codes for configuration. Seven scenarios in recovery runbook.|Lost factors require a separately approved private procedure.|
|R03A-06 PASS|Availability checked a mailer name and some screens implied successful delivery.|Verify array transport, block unavailable changes, show service-wide status and neutral acknowledgements. Exception and disabled mail tests passed.|Live delivery requires a reviewed change and approval.|
|R03A-07 PASS|User fields hold only initial version and time.|Preserved initial values and documented document access, immutable revision and historical ledger requirements.|No legal publication, re-consent system or retention approval.|
|R03A-08 PASS|Failed login events lacked a target. Exceptions could contain private bindings.|Known account target correlation, fixed failure messages and redaction tests. Unknown accounts remain unattributed.|Review ingress logs, key rotation, immutable export and alerts separately.|
|R03A-09 PASS|Several worker tests stopped at service predicates.|Retained those checks and added independent HTTP sessions, in-flight barriers, operator races and next-request denial.|An already authorised response may finish. No production load certification.|

See [route matrix](../architecture/identity-architecture.md), [threat model](../security/authentication-threat-model.md), [sessions](../security/session-management.md), [recovery](../operations/account-recovery.md), [incident response](../operations/security-incident-response.md) and [activation policy](../governance/identity-policy.md).

## J–K. Verification

[Testing report](../testing/phase-03a-test-report.md) contains commands, measured timing, versions, exit codes, issue resolution, database plans and limitations. All 129 tests and 1,063 assertions passed. Each of SQLite, MySQL and MariaDB passed 90 checks. Together these include 51 races. The 62 strict public HTTP checks and six browser suite runs passed. [Updated screenshots](../testing/phase-03a-screenshots/) use synthetic data.

## L. Amendment criteria

PASS refers to development implementation or verification only. No operational or legal permission follows from these results.

|ID|Criterion|Status|Evidence|
|---|---|---|---|
|AC-03A-01|Reviewed repository baseline verified.|PASS|Verified refs and run in B|
|AC-03A-02|Existing identity architecture preserved.|PASS|Laravel guard, grant registry, role enum and closed gate retained|
|AC-03A-03|Registration enumeration risk addressed or explicitly qualified.|PASS|Matching guest responses, timing observation and residual risk|
|AC-03A-04|Duplicate registration cannot authenticate an existing account.|PASS|Suspended and duplicate fixtures remained guests with intact data|
|AC-03A-05|Concurrent registration safety preserved.|PASS|One insert, two neutral HTTP responses|
|AC-03A-06|Email confirmation GET performs no account mutation.|PASS|Repeated preview preserved address and digest|
|AC-03A-07|Email replacement requires protected POST confirmation.|PASS|Explicit token, current password and signed POST|
|AC-03A-08|Email-change ownership and reauthentication verified.|PASS|Wrong owner, wrong password, stale and unassured access rejected|
|AC-03A-09|Email-change replay and concurrency protection verified.|PASS|Superseded, replayed and competing confirmations tested|
|AC-03A-10|Concurrent primary authentication throttling verified.|PASS|7 HTTP attempts, 5 reservations, 2 limited per engine|
|AC-03A-11|Concurrent MFA throttling verified.|PASS|7 challenges, 5 reservations, 2 limited per engine|
|AC-03A-12|Privileged operator throttling reviewed.|PASS|7 operator attempts, 5 reservations, 2 limited per engine|
|AC-03A-13|Session lifecycle and query strategy documented and verified.|PASS|EXPLAIN plans, idle boundaries and stale public header tests|
|AC-03A-14|Expired-grant handling cannot affect active grants.|PASS|Scoped dry run, active and foreign grant preservation|
|AC-03A-15|Existing session revocation guarantees preserved.|PASS|In-flight change blocked and subsequent access denied|
|AC-03A-16|Lost-authenticator recovery restrictions accurately documented.|PASS|Recovery session guidance and seven-case runbook|
|AC-03A-17|Password recovery does not bypass MFA.|PASS|Reset and subsequent MFA challenge tests|
|AC-03A-18|Identity email availability accurately communicated.|PASS|Unavailable transport, uniform recovery and resend status|
|AC-03A-19|Live identity email remains disabled.|PASS|Array-only transport and synthetic mailbox|
|AC-03A-20|Legal acceptance limitations documented.|PASS|Initial record preserved, future ledger and publication gates documented|
|AC-03A-21|Security audit correlation reviewed.|PASS|Known target, claimed actor and unattributed unknown attempts|
|AC-03A-22|Sensitive audit and log redaction verified.|PASS|Audit fields, failure log and sensitive input assertions|
|AC-03A-23|Identity route and assurance matrix updated.|PASS|Account and operator matrix, explicit method and assurance changes|
|AC-03A-24|Sensitive error and caching protections verified.|PASS|403, 419, 500 and redirect header assertions|
|AC-03A-25|SQLite database verification passes.|PASS|SQLite 90 checks|
|AC-03A-26|MySQL database verification passes.|PASS|MySQL 8.4 90 checks|
|AC-03A-27|MariaDB database verification passes.|PASS|MariaDB 11.4 90 checks|
|AC-03A-28|Existing public HTTP verification preserved.|PASS|31 public HTTP checks per strict engine|
|AC-03A-29|Expanded concurrency verification passes.|PASS|51 races across three engines, including 18 retained|
|AC-03A-30|Complete applicable automated test suite passes.|PASS|129 tests, 1,063 assertions|
|AC-03A-31|Browser regression verification passes.|PASS|Two suites per engine, five widths and real captures|
|AC-03A-32|Dependency and engineering checks reviewed.|PASS|Dependency fixes, audits, build, Pint, PHPStan and workflow lint|
|AC-03A-33|Owner governance records and SRS checksum unchanged.|PASS|Original three file digests in N|
|AC-03A-34|Requirements traceability updated.|PASS|73 IDs in original order|
|AC-03A-35|Disabled registration and legacy administration preserved.|PASS|Default-off registration and unchanged admin gate tests|
|AC-03A-36|No real account provisioning or production changes.|PASS|Only synthetic accounts and disposable databases|
|AC-03A-37|Existing Draft PR #3 remains unmerged.|PASS|PR #3 draft state rechecked in delivery record|
|AC-03A-38|Phase 04, launcher and SSO remain unimplemented.|PASS|No launcher, federation or Hub implementation|

## M–N. Original criteria and traceability

[Original criteria AC-03-01 through AC-03-60](phase-03-completion-report.md#o-acceptance-criteria-reassessed-for-phase-03a) were reassessed individually. All 60 remain PASS for development. [Traceability](requirements-traceability.md) retains all 73 requirement identifiers in order. SHA-256 digests match the reviewed head.

|Record|SHA-256|
|---|---|
|SRS v0.1|18262a9b330c764ef4376c64229810c4a2b8500eb06b1107f42ad39d5879ff6f|
|SP2-ODR-001|0cc7b65cfca9e5d42814e22ab577a6a10e37462505dd382f878267b7aa1d74c4|
|SP2-ODR-002|12b3b35bd0f808d6cffa86e8af4ab6092052dd3b3e283198a355727fb83f91c7|

## O–S. Delivery and decisions

One consolidated feature push is planned after local checks. The delivery record on PR #3 supplies actual push count, final SHA, workflow, job duration, tested SHA and outcomes without another evidence-only build. Workflow permissions remain unchanged.

|Gate|Verdict|
|---|---|
|Phase 03A technical implementation|PASS in development|
|Independent review readiness|READY for technical review|
|Phase 03 foundation acceptance|PENDING explicit owner acceptance|
|Development merge|HOLD until independent review and owner decision|
|Registration activation|NO-GO pending legal approval, identity mail and operational readiness|
|Privileged administration|NO-GO pending individual resource policies, security review and real provisioning authority|
|Production deployment|NO-GO pending hosting, recovery, logging, retention, live mail, migration and owner approval|
|Phase 04|NO-GO pending acceptance, verified merged baseline and separate implementation authority|

Visitor tracking, unapproved external destinations, launch, SSO, live identity mail and real privileged provisioning remain closed.
