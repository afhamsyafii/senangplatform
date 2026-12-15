# Baseline and threat model

Phase 01 baseline preserved for historical comparison. See [Phase 01A review](phase-01a-security-review.md) for current mitigations and remaining risks.
WebBoundary checks Host against APP_URL with loopback allowances only for local/testing. No forwarded proxy trust added. Outside those environments require secure transport, HTTPS origin, key, secure sessions and debug off. Only local/testing may enable debug. Host-only HttpOnly SameSite=Lax sessions, login regeneration and CSRF are retained. Reject unknown hosts at ingress as well. Static files bypass Laravel headers. CSP restricts base, objects, forms and framing. It does **not** block all scripts. Inventory legacy inline scripts, CDN and rich content before nonce enforcement. Test HTTPS and redirects before enabling staged HSTS. No preload or subdomain mandate.

|Threat|Current control|Required follow-up|
|---|---|---|
|Account takeover|Hashed passwords, login throttle, CSRF, session regeneration|Address reset enumeration and log mail exposure. Expiring verified email, reauthentication, MFA and revocation|
|Escalation and IDOR|Closed admin gate, profile subject from session|Per-object policies, least privilege and final administrator safeguards|
|XSS|Escaped new views and frame denial|Legacy page_content and solution_content use raw HTML. Sanitise with an allowlist, review inline video handlers, URLs and CDN integrity before exposure|
|CSRF and SQL injection|Web token checks, ORM binding, request validation|No GET mutations. Bound parameters and explicit write allowlists. Audit legacy raw expressions|
|Open redirects and SSRF|No managed launch route, CAPTCHA verification fixed endpoint|Validate old editorial and video links. Apply integration policy at save and launch|
|Malicious destinations and identity spoofing|Admin disabled and no federation|Dual approval, immutable version, verified issuer/subject and sandbox negatives|
|Secret leakage|Sanitised template, ignored local files, debug restrictions, visitor middleware detached|Vault, rotate on suspicion, redact traces and access logs. Remove historic analytics under approved policy|
|Dependency compromise|Locks, targeted updates, PR audits, pinned actions|Review advisories and provenance, vendor assets and CDN separately. Block unresolved high/critical issues|

## Future identity controls

Guest, verified member, content editor, application manager, support agent, security administrator and super administrator are separate scopes. Organisation owner/member deferred. Bootstrap first administrator through an owner-approved audited private procedure with mandatory TOTP and one-use recovery codes. No public elevation, default admin, client roles, self-grants or impersonation. Lock and count authorised administrators atomically before removal. Require verified registration and terms, secure recovery, password and email changes with reauthentication and notifications, session review and revocation, suspension and deletion controls. Proposed idle windows 120 minutes for members and 30 for staff await approval and role enforcement. Existing registration and account deletion are legacy behaviour requiring review.

## Classification and response

Public approved editorial material only. Restrict profile, contact, support, visit and launch data to their purposes. Keep upload originals private, validate type and size, randomise names, scan before release and prevent execution. Existing public profile image handling needs review. No external health, child, financial or credential data. Encrypt backup and identity secrets separately. Require privacy review including Malaysian PDPA applicability, notices, consent, processors, cross-border transfers and access/deletion requests.

Proposed retention only: launch 90 days, security/audit 365 days, support 12 months after closure, backups 30 days. No deletion job enabled. Future structured events contain UTC time, correlation ID, actor reference, action, target, reason code and outcome. Restrict append-only audit access. Never log payloads, email links, passwords, cookies, session IDs, auth headers, reset/MFA/recovery codes, tokens or private keys. Alert on failed auth spikes, privilege and destination changes and integration errors. For incidents isolate the affected release, suspend integration, preserve redacted evidence, revoke sessions, rotate exposed credentials, notify security/privacy owners, recover from verified state and document cause.
