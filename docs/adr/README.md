# Decision register • 2026-12-15

All seven decisions are proposed for owner review. Local implementation does not approve a production stack.

|ID and status|Context|Decision|Alternatives|Rationale|Consequences|Dependency|
|---|---|---|---|---|---|---|
|ADR-001 Proposed|Working Laravel site, production provenance unknown|Scenario A, incremental branch|Greenfield, replace or migrate immediately|Avoid data loss and URL churn|Retain technical debt and lock risky staff actions|Confirm deployed source and rollback path|
|ADR-002 Proposed|Laravel 12.77.0 security support ends 24 February 2027|Laravel 13.46.0 on PHP 8.4, Pest 4 and PHPUnit 12. Retain Blade, Vite 7, Node 24, Tailwind 3 and Alpine 3|Remaining on 12 shortens the security window|[Official support](https://laravel.com/docs/13.x/releases) lists 13 from 17 March 2026 with bug fixes through Q3 2027 and security fixes through 17 March 2028|PHP minimum rises from 8.2 to 8.3. Preserve existing session encoding and test dependencies on each patch|Owner lifecycle approval and target-host checks remain open|
|ADR-003 Proposed|Small integrated workflows|One deployable with module-owned rules and transactions|Microservices or unrestricted shared models|Avoid network and consistency overhead|Enforce boundaries in review, extract when justified|Module ownership|
|ADR-004 Proposed|Central account only|Local Laravel sessions now. Reassess dedicated IdP at pilot|Self-hosted Keycloak gives control but needs patching and HA. Managed IdP reduces operations but adds cost and data residency review. Custom identity server increases risk|Providers have no confirmed federation support|No global login or logout. Privileged MFA and RBAC prerequisite|Owner bootstrap and identity policy|
|ADR-005 Proposed|Existing relational history with ordering defects|SQLite for isolated checks, InnoDB MySQL or MariaDB proposed for production|SQLite-only or rewrite history|Preserve data and transactional constraints|Test collation, FKs and rollback on target engine first|Verified ledger, version and restore test|
|ADR-006 Proposed|External source unavailable|Approved redirects first. OIDC preferred for modern providers, SAML for enterprise metadata, provider-specific only after review|Embedded authentication or automatic email linking rejected|Each protocol needs explicit trust and sandbox validation|Stable issuer plus subject mappings, independent version approval, no IdP installed|Provider contract and separate pilot gate|
|ADR-007 Proposed|Host capabilities unknown|Environment-specific secrets, built assets, public-only root, read-only PR CI|Shared credentials, push deployment, public project root|Reduce exposure and isolate verification|No automatic release. Restore and worker procedures required|Hosting checklist and approval|

## Phase 01A amendments • proposed for owner review

- ADR-004 retains existing login and self-service with registration closed by default. No verification backfill. Staff continuity is a production blocker.
- ADR-005 adopts [deferred FK creation](../operations/database-compatibility.md) and symmetric disposable inverses. Reject filename changes and ledger manipulation. Completed schemas are unchanged. Partial ledgers require inspection.
- ADR-006 applies exact, initially empty product and editorial approvals to legacy surfaces. Separate trusted local media and provider-specific video embedding. Symfony HTML Sanitizer 7.4 fits PHP 8.4 and the existing Symfony component line. Prefer allowlisted output over raw HTML or destructive mass cleanup. Unsupported formatting can disappear.
- ADR-007 retains one read-only PR job. Run the three-engine suite locally, avoiding three more runners per change. Plan target-host staging and Laravel lifecycle work before release.

## Phase 01B amendment • ADR-002

The development upgrade supersedes the Phase 01A framework selection. PHP 8.4 remains within Laravel 13's supported 8.3–8.6 range. [Compatibility assessment](../implementation/phase-01b-closeout-report.md) records the package constraints and [session transition gate](../operations/deployment.md). Review support dates before release and plan the next upgrade before security coverage expires.
