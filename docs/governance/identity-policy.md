# Identity policy · development only

[SP2-ODR-002](decisions/SP2-ODR-002.md) is the authority for Phase 03. SP2-ODR-001 still governs the development baseline. Independent technical review and explicit owner acceptance remain open.

|Control|Enforcement|
|---|---|
|New passwords|15 to 1,024 characters, including spaces and Unicode, confirmation required. Reject NUL. Argon2id with 64 MiB, three passes, one thread. No composition rule or scheduled expiry.|
|Legacy credentials|Preserve hashes. Check bcrypt only up to 72 bytes. Verify supported Argon2 variants and upgrade on successful password proof. Unknown formats require reviewed recovery.|
|Verification|Signed, account and address bound links expire in 60 minutes. Require verification for membership.|
|MFA|Optional for members. Mandatory TOTP enrolment for every staff role. A password alone grants no staff session.|
|Reset|One-use broker tokens, 60 minutes. Reset ends every session and preserves MFA.|
|Sessions|Encrypted JSON database sessions. Members idle out at 120 minutes and staff at 30. No persistent recaller.|
|Sensitive operations|Password supplied with request or confirmation within ten minutes. Current authenticated MFA assurance when enrolled. Factor changes and operator actions require a fresh authenticator code.|
|Deletion|Members can request and cancel. Restrict access during review. No erasure, schedule or automatic processing. Staff must first undergo reviewed privilege removal.|
|Activation|Registration defaults off. Synthetic exercise requires local/testing, array mail, PUBLIC_REGISTRATION=true, REGISTRATION_READY=true and a specific REGISTRATION_TERMS_VERSION. No production path, published terms or live mail approval.|
|Administration|Only explicit private development CLI actions for synthetic accounts. Legacy routes deny every role. No real operator provisioning.|

The 1,024 character cap, ten-minute confirmation, five-minute challenge, drift window and single-role model are implementation choices for review. An offline compromised-password corpus would avoid sending credentials to third parties. Dataset source, licensing, updates and availability need review before adoption. No breach screening is active.

## Phase 03A · release dependencies

Initial synthetic registration writes terms_version and accepted_at once. A duplicate cannot revise these fields. They do not constitute a historical legal ledger. Keep these original values if a future migration adds acceptance history. Before any activation, obtain approved terms and privacy notices, assign immutable version IDs and content digests, provide accessible links to the exact applicable documents before consent and disclose purposes, deletion restrictions and retention. Record each acceptance in a separate append-only history by identity, version, timestamp and scope. Determine which revisions require renewed acceptance, how refusal restricts access and how corrections or withdrawal are recorded without overwriting history. No legal CMS, policy text or acceptance schedule is approved.

Delivery requires local/testing and an array mailer backed by the array transport. Missing or substituted transports close signup and prevent new pending changes. Recovery and verification display uniform availability. Synthetic transport errors are redacted. A request acknowledgement is not a delivery receipt. Live activation needs a separate reviewed change and owner permission, provider privacy terms, protected credentials, sender authentication, verified origin, queue security, retry and bounce handling, abuse controls, redacted observability, staging delivery evidence and a tested disable procedure. No live credentials were used.
