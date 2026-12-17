# Managed redirect and privacy

A member submits a same-tab POST with CSRF proof and the version displayed on the card. The route supplies only a positive integer application ID. The submitted version is a stale-page guard. No redirect address, query string, user ID or next path is accepted.

1. Web middleware checks membership, the active session, MFA, verification and a 12 per minute account budget.
2. Marketplace locks the member, repeats identity and grant assurance, then locks the visible solution, enabled pointer and matching version. Registry writes serialise on the same solution. SQLite serialises writers. A prior suspension, revoked grant, unpublication, disabled pointer or revoked review prevents launch.
3. Registry checks independent review, current slug, HMAC, canonical HTTPS, version ownership, test environment, explicit synthetic gate, fixed fixture address and existing product allowlist. Real destinations cannot be enabled through configuration alone.
4. The launch row and restricted redirect.issued audit commit together. Commit is the authorisation point. A persistence error rolls back and returns an error without Location. The controller emits HTTP 303 after commit. A denial at resolution records launch.denied outside member history. Middleware and malformed requests can terminate before resolution.

Only the initial redirect decision is known. Browser delivery, subsequent provider redirects, authentication and duration are unobservable. A later revocation cannot recall a committed redirect. No external credentials, token, cookies, IP, referrer, user agent or URL are stored in launch history.

## Recently Accessed

Every launch_events row denotes a redirect issued by the application. The displayed list joins MAX(issued_at) per member and application to current published solutions, ordered newest first with an ID tie break. The dashboard limits to three. The history page paginates by twelve. UTC is displayed in Asia/Kuala_Lumpur. Revoked applications remain visible only while published, with current availability.

A confirmed DELETE locks the current account and deletes only that member's launch_events, including hidden applications. If clear commits first a later redirect is visible. If launch commits first clear removes it. Restricted identity audit and registry evidence survive. The user can remove ordinary history without implying erasure of audit data or backups. No scheduled deletion runs. The proposed 90 days and any other retention period require separate approval.

## Restricted context

Audit::launch appends actor and target (the authenticated member), event, outcome, UTC time and two nullable internal IDs to identity_events. The successful pair comes from the locked resolution. A denied resolution records a known solution and only a matching version with historical approval evidence, including revoked or unpublished references. Unknown IDs remain null. These IDs describe the attempted review reference without certifying current validity. Requests stopped by earlier middleware or validation do not reach this decision. Two fixed event names suffice without a free-form reason.

The transaction must commit both the personal event and restricted decision before returning a URL. A write failure rolls back and suppresses Location. The member lock orders clearing against launch. Independent numeric snapshots have no cascading foreign key or dependency on launch_events. Existing composite ownership constraints still govern live references. Migration 2026_04_04_000001 leaves older events null and adds the action index. Down loses the new context and is for disposable rehearsal only.
