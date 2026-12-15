# Senang engineering rules

Read docs/SRS.md (SP2-SRS-001 v0.1), docs/implementation/roadmap.md and the relevant ADRs first. Preserve the specification. Record conflicting evidence and propose amendments separately for owner approval. Phase 01 stops at foundation. Obtain explicit approval before subsequent phases, architecture changes, enabling admin, changing destinations, merging or deploying.

Use the existing checkout and a focused feature branch from verified main. Preserve user edits. No direct main changes, force pushes, production access or automated deployment. Use small conventional commits and a draft PR with evidence and limitations.

Follow PSR-12, Laravel Pint, typed focused methods, Blade components with escaped translated labels, modular JS and accessible responsive tokens. Keep controllers thin. Put validation in requests, permission checks in gates/policies, multi-write transactions in application services and reusable rules in domains. Avoid speculative layers. Never accept role or redirect input as authority. Keep admin closed until MFA and policies pass. Never collect external credentials, cookies, tokens or sensitive provider records. SSO needs separate approval and sandbox evidence.

Never commit secrets, user data or logs. Preserve existing migrations and data. No destructive operations outside a fresh disposable test database. Verify target and backups before schema changes. Never run the full legacy rollback on shared data. Use synthetic fixtures and the README checks, including build, audits, scoped static analysis, formatting and Pest. Test denials, error paths and migration reversibility. For UI changes check keyboard, focus, reduced motion and 320–1440 px. Update traceability, decisions and test evidence with changes.
