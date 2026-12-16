# Identity data model

Migration 2026_04_01_000001_extend_identity retains the existing users primary key, email, verification timestamp, password, image, timestamps and relationships. A required unique SHA-256 key over trimmed UTF-8 lowercase email supplies consistent application lookup. The original email unique index still applies, so a stricter engine collation may reject additional pairs. The key is a lookup index and offers no anonymity.

|Record|Lifetime and invariant|
|---|---|
|users.role|One constrained assignment per identity, default member. A code-reviewed enum defines permissions. No mutable grants or public assignment fields.|
|users.auth_version, suspended_at, deletion_requested_at|Version invalidates stale proofs. Suspension and pending deletion are explicit restrictions. Changes append history.|
|users.terms_version, accepted_at|Atomic original acceptance. Legacy accounts stay null. A future re-consent workflow needs version history.|
|users.totp_secret, last_step, recovery|Encrypted Laravel cast, last accepted time step and JSON array of one-time digests. Row lock serialises consumption and replacement. Hidden in model output.|
|users.pending_email, pending_digest|At most one pending address. Digest binds token and address. Signed URL carries expiry. Successful change or revocation clears both.|
|password_reset_tokens|Existing email primary key, broker hash and UTC issuance. Lock the user before issue, validation or consumption.|
|sessions, identity_sessions|Encrypted framework payload plus many UUID grants per user with version, MFA flag, coarse browser and UTC last activity. User FK cascades grant cleanup.|
|identity_control|Singleton serialises grants and last-super checks and records first bootstrap.|
|identity_events|Independent numeric actor and indexed target, action, outcome and UTC timestamp. No cascading foreign keys to erase investigation history.|

Application timestamps use UTC. Session activity displays Asia/Kuala_Lumpur. Pending and expired metadata may remain until review. No retention schedule, analytics stream, general role editor or future Hub tables.

Phase 03A adds identity_attempts for transactional, keyed attempt counters. The primary key is a scoped HMAC, used counts accepted reservations, and expires_at is the fixed UTC epoch deadline. No FK to users is needed for guest origins and unknown accounts. The SQLite grant-list index and cleanup predicate are documented in [session management](../security/session-management.md). Identity and acceptance columns remain unchanged.
