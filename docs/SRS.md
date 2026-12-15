PRODUCT SPECIFICATION  /  DECEMBER 2026

# Senang Platform 2.0

# Software Requirements Specification

Central application portal • Personalised digital workspace • SSO-ready ecosystem

A proposed upgrade of senangplatform.com into a unified entry point for Senang and approved third-party applications. The initial release is independent of external application source code; federated sign-in is a separately gated capability.

| Document control | Value |
| --- | --- |
| Document ID | SP2-SRS-001 |
| Version / status | 0.1 — Draft for owner approval |
| Date | 15 December 2026 |
| Project / working name | Senang Platform 2.0 / Senang Hub (proposed) |
| Repository | github.com/afhamsyafii/senangplatform |
| Current website | https://senangplatform.com/ |
| Intended readers | Product owner, developers, QA, hosting administrators, external platform owners |

## Reading guide

| Section | Scope |
| --- | --- |
| 01–02 | Product scope, baseline, actors and workflows |
| 03–05 | Public site, authentication, user workspace and administration |
| 06–07 | Architecture, data model and integration contract |
| 08–09 | Security, UX, non-functional and operational requirements |
| 10–11 | Acceptance, delivery phases, decisions and references |

Priority key: M = mandatory for the initial release; S = subsequent enhancement; C = conditional on verified partner support. All numeric service targets are proposed, not measured.

SPECIFICATION  /  01

# Product scope & baseline

Objective: provide a trusted, convenient starting point for digital work without misrepresenting access to external applications.

## Release boundary

| Initial release (M) | Later / explicitly excluded from MVP |
| --- | --- |
| Public catalogue, verified user accounts, onboarding, recommendations, searchable registry, favourites, recent launches, admin controls, essential support and audit. | Organisation workspaces, partner federation, verified external identities, provisioning, subscription synchronisation and cross-platform data. |
| Launch approved external HTTPS URLs using normal browser navigation. Existing valid external sessions may work automatically. | No credential replay, password vault, cookie copying, iframe login, reverse proxy of external logins, or access bypass. |
| Track portal activity only; show honest external sign-in status. | No claim that a launch is a successful external login or that a saved app is a paid subscription. |

## Current catalogue inventory

| Platform | Category / published website host |
| --- | --- |
| Senang Akaun | Accounting / senangakaun.com |
| Senang Brain | AI tools / current website link points to senangakaun.com; correct target TBD |
| SenangBizCard | Digital business card / senangbizcard.com |
| Senang Jaga | Welfare and care / senangjaga.com |
| Senang-O | Digital ordering / senang-o.com |
| Senang Society | Community management / senangsociety.com |
| Senang Kids | Kindergarten / senangkids.com |
| Senang LMS | Learning management / senanglms.com |

Source: public Senang Platform page [1]. These are published website destinations, not verified login URLs or confirmed SSO providers. The GitHub connector reports main and a size of zero; repository contents and production stack remain unverified. Phase 01 must inspect both before choosing migration versus greenfield implementation.

SPECIFICATION  /  02

# Actors, permissions & journeys

A portal account establishes identity in Senang Hub only. External applications enforce their own accounts, organisations and permissions.

## Role model

| Role | Allowed actions |
| --- | --- |
| Guest | Browse published pages and applications; register; request demo or support. |
| Verified member | Maintain own profile, preferences, saved apps, launches, own tickets and sessions. |
| Organisation owner / member (S) | Invite or remove members as authorised; scoped workspace preferences; no implied external entitlement. |
| Content editor | Manage draft content and media; publish only with explicit permission. |
| Application manager | Manage application metadata; submit destination changes for approval. |
| Support agent | View assigned support records; no password, MFA secret or unrelated profile access. |
| Security administrator | Suspend accounts, manage roles/sessions, review security logs; no self-elevation. |
| Super administrator | Approve sensitive registry/integration changes; manage permissions with MFA and auditing. |

## Primary user journeys

| Journey | Required result |
| --- | --- |
| New member | Public site → register → verify email → optional onboarding → dashboard → select app → approved destination. |
| Returning member | Login (and MFA when enabled) → dashboard → saved/recent app → redirect; external app may request login. |
| Discover app | Search/filter → detail → save or launch. No external account? Show provider registration or support URL if verified. |
| Launch failure | Disabled app or invalid/missing destination → do not redirect; explain and offer support. |
| Sign out | Revoke portal session and clear its cookie. Explain that external application sessions may remain active. |
| Future federated user | Choose SSO-enabled app → external service uses trusted IdP → provider authorises user → verified session, if eligible. |

Permissions are deny-by-default and enforced on the server for every route and record. A role name in the UI is never an authorisation decision.

SPECIFICATION  /  03

# Public site & authentication

Public pages must remain indexable and usable without a Senang account. Authentication is local to the portal in the initial release.

## Public experience

| ID / Priority | Functional requirement / acceptance condition |
| --- | --- |
| PUB-01 / M | Homepage explains the ecosystem, available products, and truthful portal access; clear Sign in, Register and Explore actions. |
| PUB-02 / M | Directory supports published apps, category/search filters and pagination; drafts and disabled listings are not publicly exposed. |
| PUB-03 / M | Detail page shows verified descriptions, logo, category, target audience, access method and approved links; unavailable information stays hidden. |
| PUB-04 / M | CMS supports home sections, product content, FAQs, legal pages and contact/demo forms with server validation, rate limits and confirmation. |
| PUB-05 / S | Insights and tutorials have draft/publish states, slug redirects, SEO metadata, and related application links. |

## Account lifecycle

| ID / Priority | Functional requirement / acceptance condition |
| --- | --- |
| AUTH-01 / M | Register with name, email, password and terms acknowledgement; unique normalised email; never allow public role selection. |
| AUTH-02 / M | Email verification uses expiring signed links and throttled resends. Unverified users cannot launch apps or access protected features. |
| AUTH-03 / M | Login uses framework authentication, generic failures, throttling and session rotation; safe internal intended destination only. |
| AUTH-04 / M | Password reset uses expiring one-use tokens and non-enumerating responses; revoke other sessions after reset. |
| AUTH-05 / M | Offer TOTP MFA and one-time recovery codes to members; require MFA for privileged staff. Protect enrolment/reset with reauthentication. |
| AUTH-06 / M | Users can change password/email, review sessions, revoke other sessions, sign out and request account deletion; verify new email before switching. |
| AUTH-07 / M | Suspended/deleted users are denied access and sessions revoked. Admin bootstrap via controlled CLI; no shared default credentials. |
| AUTH-08 / S | Optional social identity login via vetted OIDC provider; link only after authenticated, explicit ownership verification. |

SPECIFICATION  /  04

# Registered user workspace

The dashboard is the primary application launcher, not a replica of external products.

| ID / Priority | Functional requirement / acceptance condition |
| --- | --- |
| HUB-01 / M | Dashboard shows greeting, pinned/favourite apps, recent launches, recommendations, announcements and discovery action; no invented usage metrics. |
| HUB-02 / M | Optional onboarding collects purpose, industry, organisation size and interests. Users may skip and update later; no sensitive personal data required. |
| HUB-03 / M | All Applications offers search by name/description, category, provider, and access type; stable sorting, pagination, empty and error states. |
| HUB-04 / M | Members save/remove and favourite applications; unique user/app record. Saved status is independent of account or subscription status. |
| HUB-05 / M | Launch action resolves an approved application ID server-side, rechecks access/status, records a launch attempt and redirects to the verified destination. |
| HUB-06 / M | Recently Accessed lists last launch request by app with timestamp; user may clear own history. Label events as launches, not logins. |
| HUB-07 / M | Rule-based recommendations use explicit interests and industry tags; display reason, allow dismissal and fall back to featured apps. |
| HUB-08 / M | App cards show logo, category, description, access label and action; external sign-in required unless federation is proven and active. |
| HUB-09 / M | Account settings include personal details, preferences, security and privacy; view own notifications, mark read, manage preferences. |
| HUB-10 / M | Support: submit subject, category, description and optional app reference; view only own tickets and replies. No sensitive external records. |
| HUB-11 / S | Organisation workspace invites, membership roles and shared app lists. Verify invite email, enforce tenant scoping and owner transfer. |
| HUB-12 / C | Connected Accounts lists only verified external subject mappings; link/unlink with reauthentication and provider consent; external permissions stay separate. |

## Recommendation rule

Proposed score: +5 for a matching selected interest, +3 for a matching industry, +1 for featured status. Rank active published apps by score then display order and name. Deduplicate, exclude dismissed apps, and show reason. Do not infer health, child, or financial data. Admin can version rules; test deterministic ranking and no-match fallback.

SPECIFICATION  /  05

# Administration & governance

Administrative functions operate within the same application initially, with separate route groups, authorisation policies and audit records.

| ID / Priority | Functional requirement / acceptance condition |
| --- | --- |
| ADM-01 / M | Overview reports verified registrations, active listings and launch requests over a selected date range; no external login/subscription totals. |
| ADM-02 / M | User management supports search, verification/status review, suspension/reactivation and session revocation; restrict exports and log sensitive actions. |
| ADM-03 / M | Application CRUD: slug, name, provider, description, logo, category, official site, login/registration/support URL, access method, status, tags and order. |
| ADM-04 / M | Registry changes to destination or integration require independent approval before publication; keep previous approved version, actor, date and change reason. |
| ADM-05 / M | Categories and recommendation tags/rules can be created, ordered, retired and reassigned without orphaning applications. |
| ADM-06 / M | Content and media support draft, preview, publish and archive; restrict uploads by type/size, sanitise rich text, prevent executable files. |
| ADM-07 / M | RBAC: create and assign authorised roles/permissions; block self-elevation, last-super-admin removal and unauthorised role edits. |
| ADM-08 / M | Support queue supports assignment, open/pending/resolved states and replies; separate member-visible responses from internal notes. |
| ADM-09 / M | Publish targeted announcements with date window, draft state and dismissal/read state; no bulk marketing by default. |
| ADM-10 / M | Settings cover site identity, support contact, approved domains, legal versions and operational flags; secrets stored outside ordinary CMS records. |
| ADM-11 / M | Audit log records actor, action, target, outcome, time and redacted changes. Restrict access and export; no ordinary edit/delete control. |
| ADM-12 / C | Integration console manages protocol metadata, approval, test status, credential reference, rotation and emergency disable. Never expose secrets in UI. |

A single-owner deployment must not bypass independent destination approval silently: designate a second approver before external launch activation, or use an explicitly approved, audited manual release gate.

SPECIFICATION  /  06

# Architecture & data model

Proposed modular monolith. Confirm PHP, database, mail, queues and hosting constraints before selecting supported framework versions.

## System boundary

Browser → Laravel public / hub / admin route groups → application services and policies → MySQL or MariaDB. Mail and background jobs handle notifications. Launch service performs approved browser redirects. External applications are independent trust boundaries; optional identity provider is introduced only for an approved SSO pilot.

## Logical schema

| Entity / relationship | Core fields and integrity |
| --- | --- |
| users; user_profiles (1:1) | id, unique email, password hash, verification/status; locale, industry and interests; profile FK unique. |
| roles; permissions; pivots | Unique names and membership pairs; explicit guard and policy checks. |
| categories; applications (1:N) | Unique slug; provider, tags, publication/operational state, access method; FK category. |
| application_versions (N:1) | Versioned URLs, allowed hosts, metadata, approver, timestamps; approved version pointer. |
| user_applications (M:N) | Unique user_id + app_id; saved/favourite flags and timestamps; no external entitlement field. |
| launch_events (N:1 each) | User/app, approved version, timestamp, outcome (redirect issued / blocked); index user/time and app/time. |
| recommendation_rules; dismissals | Version, matching tag/weight, priority; unique user/app dismissal. |
| pages; media; announcements | Slug/version, publication status, storage reference; announcement recipients/read state. |
| tickets; ticket_messages | Owner, assignee, app, status, timestamps; private/internal message flag. |
| audit_events; legal_acceptances | Actor/action/target/time and redacted metadata; user/legal version/time. |
| organisations; memberships (S) | Unique organisation/user pair, role/status; tenant scoped records. |
| integrations; external_identities (C) | Protocol/issuer, metadata, secret reference, test state; unique integration/issuer/subject mapping. |

Use FK constraints, transactions for dependent writes, UTC storage, Asia/Kuala_Lumpur display default, migration tests and explicit deletion/retention rules. Actual schema may evolve through reviewed migrations.

SPECIFICATION  /  07

# External integration contract

No external source code access is assumed. Configuration or cooperation by the provider is sufficient only when supported.

## Registry access states

| State | Behaviour |
| --- | --- |
| Unverified / draft | Not launchable. Admin verifies canonical URLs and provider ownership. |
| Redirect ready | Open approved HTTPS login or website; user authenticates at provider if needed. |
| SSO testing | Redirect remains available; test federation only in approved environment. |
| SSO active (C) | Launch via provider-supported entry point; trusted IdP and provider enforce identity and entitlement. |
| Maintenance / disabled | Block launch; display maintenance or unavailable state; offer approved support route. |

## SSO acceptance contract (conditional)

| ID / Priority | Functional requirement / acceptance condition |
| --- | --- |
| INT-01 / M | Registry permits only approved canonical HTTPS origins and reviewed paths. No user-supplied redirect destinations, credentials or tokens in launch URLs. |
| INT-02 / C | Obtain written provider confirmation of OIDC, SAML or documented login API, sandbox, ownership, provisioning and logout policy before implementation. |
| INT-03 / C | Use established identity provider (e.g., Keycloak or managed IdP) and maintained libraries. Portal and participating app are relying parties; avoid building custom IdP. |
| INT-04 / C | OIDC: authorisation code + PKCE, state/nonce, exact redirect URI, signature/issuer/audience/time validation; bind identity to issuer + subject, not email alone. |
| INT-05 / C | SAML: validate trusted metadata, signatures, audience/recipient, request correlation, expiry and replay protection; manage certificate rollover. |
| INT-06 / C | Provider API: only documented delegated auth mechanism, minimal scopes, consent, short-lived credentials and revocation. API access alone does not establish a browser session. |
| INT-07 / C | Pilot tests valid/invalid identities, no account, denied entitlement, expired session, key rotation, replay, unlink, outage and fallback. No silent privilege mapping. |
| INT-08 / C | Logout affects portal only unless verified federated logout is supported; disclose scope and provide provider sign-out guidance. |

Reference baseline: OpenID Connect Core and OAuth security BCP [2–3]. SSO is not a release dependency for the initial portal.

SPECIFICATION  /  08

# Security, privacy & operations

Security controls apply from the first commit. All targets and retention defaults require owner and hosting approval before go-live.

| ID / Priority | Functional requirement / acceptance condition |
| --- | --- |
| SEC-01 / M | Enforce TLS, secure host-only HttpOnly SameSite cookies, CSRF for state changes, session regeneration and server-side expiry. Proposed idle timeout: 30 min admin / 120 min member. |
| SEC-02 / M | Use framework password hashing, rate limits on authentication/forms, MFA for staff, secret management and reauthentication for high-risk actions. |
| SEC-03 / M | Validate every request; enforce resource ownership, tenant boundaries and RBAC. Escape output, sanitise HTML, parameterise queries and restrict uploads. |
| SEC-04 / M | Block open redirects: canonical parse, exact approved host/path rules, reject userinfo, scheme-relative URLs, unexpected ports and malformed encodings. No backend fetching of arbitrary URLs. |
| SEC-05 / M | Use CSP, anti-framing policy, Referrer-Policy and appropriate security headers. External link opens with noopener/noreferrer if new tab is used. |
| SEC-06 / M | Do not collect external app passwords, cookies, health/child records or provider financial data. Encrypt integration secrets if later stored; redact logs and backups. |
| SEC-07 / M | Publish privacy notice, terms, data-purpose explanation and account deletion/request process. Assess applicable Malaysian privacy requirements before approval. |
| SEC-08 / M | Proposed retention: launch history 90 days; security/audit 365 days; support 12 months after closure; backups 30 days. Confirm legal/operational needs and deletion exceptions. |
| SEC-09 / M | Log failed auth, privilege changes, link approvals and integration failures without secrets. Alerts and documented incident response; test account suspension and emergency disable. |
| OPS-01 / M | Separate local/staging/production environments, debug off, restricted DB user, secret rotation, dependency scanning, scheduled jobs, mail delivery and health monitoring. |
| OPS-02 / M | Encrypted daily backup, tested restore, proposed RPO 24h / RTO 4h; pre-deploy DB backup, rollback plan, maintenance process and release approval. |

Design references: OWASP Authentication and Session Management Cheat Sheets [4–5]. A separate privacy/legal review is required; this SRS is not a compliance certification.

SPECIFICATION  /  09

# UI/UX & quality attributes

Visual direction: modern enterprise workspace, consistent with the Senang brand. Working name and palette require owner confirmation.

## Interface map

| Area | Proposed routes / screens |
| --- | --- |
| Public | /, /platforms, /platforms/{slug}, /solutions, /faq, /contact, /privacy, /terms |
| Authentication | /login, /register, /forgot-password, /verify-email, /mfa |
| Hub | /hub, /hub/apps, /hub/apps/{slug}, /hub/favourites, /hub/recent, /hub/discover, /hub/support, /hub/settings |
| Administration | /admin, /admin/users, /admin/apps, /admin/categories, /admin/content, /admin/recommendations, /admin/support, /admin/roles, /admin/audit, /admin/settings |
| Launch | POST /hub/apps/{id}/launch → server-approved external URL (303); no arbitrary URL parameter. |

## Design requirements

Desktop: left navigation, workspace header/search, compact greeting, My Applications grid, recommended apps with reasons, recent activity. Mobile: collapsible navigation, one-column cards and clear launch action. All actions have loading, empty, disabled, error and success states; use consistent badges for actual access capability. Use verified logos and maintain readable typography, accessible focus, keyboard navigation, 44 px touch targets where practical and reduced-motion support.

## Proposed non-functional targets

| Quality ID | Measurable acceptance target |
| --- | --- |
| NFR-01 / M | Responsive at 320–1440+ CSS px; no horizontal overflow in primary workflows. |
| NFR-02 / M | Target WCAG 2.2 AA; automated checks plus keyboard, focus, contrast and screen-reader smoke tests. |
| NFR-03 / M | Public pages target p75 LCP ≤2.5s, INP ≤200ms, CLS ≤0.1 under agreed measurement conditions. |
| NFR-04 / M | Staging load target: 50 concurrent portal users, p95 server response ≤500ms for representative cached/read routes; verify infrastructure. |
| NFR-05 / M | Support current mainstream Chrome, Edge, Firefox, Safari and mobile variants; English initial copy, translation-ready strings for BM. |
| NFR-06 / M | Maintainable modules, migrations, automated tests, dependency lockfiles, README, API/route documentation and release notes. |

SPECIFICATION  /  10

# Verification & acceptance

Release approval depends on demonstrated behaviour, not merely feature completion. IDs link the acceptance scenarios to requirements.

| Test / coverage | Pass criteria |
| --- | --- |
| UAT-01 / PUB, AUTH | Guest browses catalogue; registers, verifies, signs in and resets password. Unverified user cannot launch. |
| UAT-02 / AUTH, SEC | Expired/invalid verification and reset tokens rejected; throttling, session rotation, MFA/recovery and suspension validated. |
| UAT-03 / HUB-01–04 | Onboarding skip and completion work; search/filter/sort correct; save/favourite is idempotent and persists. |
| UAT-04 / HUB-05–06, INT-01 | Approved app redirects; malicious URL inputs, disabled/missing apps and stale approval blocked. Launch log is accurately labelled. |
| UAT-05 / HUB-07–09 | Recommendations deterministic, exclude inactive/dismissed apps, show reason; settings and notifications persist. |
| UAT-06 / HUB-10, ADM-08 | Member creates ticket and reads reply; another member cannot access it; internal notes remain private. |
| UAT-07 / ADM, SEC | Unauthorised admin endpoints denied; destination edit cannot publish without approval; audit redacts secrets; privilege escalation rejected. |
| UAT-08 / PUB, ADM-06 | Drafts inaccessible publicly; unsafe markup and executable uploads rejected; publish/retire effects verified. |
| UAT-09 / SEC, OPS | Account deletion/retention workflow, backup restore, migration on staging and rollback rehearsed; production settings checked. |
| UAT-10 / NFR | Responsive, browser, accessibility, performance and load tests meet approved target or documented waiver. |
| UAT-11 / INT (C) | Sandbox federation passes positive and negative identity, entitlement, logout and provider outage tests before activation. |

## Definition of done

Every mandatory requirement has an automated feature/unit test or documented manual UAT; all tests pass on supported PHP/database versions; no unresolved critical/high security issue; approved screenshots and test evidence supplied; staging migration and rollback verified; owner authorises merge and deployment. Conditional integration tests are required only when that integration is enabled.

Regression strategy: run lint/static analysis, dependency audit, unit tests for ranking and URL validation, policy/ownership tests, integration tests for mail/session/DB, and browser end-to-end flows. Use synthetic test accounts only. Record actual test counts and limitations in each PR; do not claim a test was run if unavailable.

SPECIFICATION  /  11

# Delivery roadmap & decisions

Use small, reviewable pull requests. No production modification or repository write has been performed for this specification.

| Phase | Deliverable / exit gate |
| --- | --- |
| 01 Foundation | Inspect source and hosting, inventory routes/data, approve architecture, initialise or migrate safely, baseline CI and security. |
| 02 Public website | Responsive catalogue, verified product content, public pages and navigation. |
| 03 Authentication | Secure account lifecycle, verified email, MFA, roles and policies. |
| 04 User portal | Dashboard, onboarding, preferences, security settings. |
| 05 Registry & launch | Admin CRUD and approval, safe launch, search, favourites and history; usable initial workspace. |
| 06 Recommendations | Deterministic matching, reasons and configurable rules. |
| 07 Admin & content | CMS, analytics, audit, RBAC and operational settings. |
| 08 Support & org | MVP support/notifications; organisations are subsequent optional scope. |
| 09 Integration readiness | Provider questionnaires, registry states and protocol design; no unsupported SSO activation. |
| 10 Pilot (C) | One approved provider in sandbox, then independently authorised rollout. |
| 11 QA / 12 Release | Security and UAT gate, staging restore, migration/rollback, owner approval and production smoke tests. |

## Open owner decisions

Confirm working name/brand, existing source availability, hosting and mail, public registration policy, approval roles, correct product/login URLs, supported provider auth methods, retention/availability targets, launch-tab behaviour and whether organisations enter a later release. No unverified provider credentials or endpoints should be invented.

## References

[1] Senang Platform: https://senangplatform.com/ (public catalogue checked 15 Dec 2026).
[2] OpenID Connect Core: https://openid.net/specs/openid-connect-core-1_0.html
[3] OAuth 2.0 Security BCP: https://www.rfc-editor.org/rfc/rfc9700.html
[4] OWASP Authentication: https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html
[5] OWASP Session Management: https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html
