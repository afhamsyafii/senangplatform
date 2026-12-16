# Identity migration and recovery

Only disposable synthetic databases were exercised. Never point verification scripts at an existing database. Run the supplied wrapper from the repository root with sqlite, mysql:8.4 or mariadb:11.4. It owns the target and the rollback exercise.

1. Before any separately approved cutover, rehearse backup restoration on an isolated copy. Freeze account writes. Inventory the migration ledger, user IDs, relationships, verification state, names and image references. Count formats using password_get_info without printing hashes. Flag unknown algorithms and legacy addresses requiring manual review.
2. Compare the unique original email index and the proposed lowercase-trimmed UTF-8 keys. The migration computes keys before DDL and stops on the first duplicate ID pair. Keep that report private. Resolve ownership through a separately authorised process and repeat until clear. Never merge, rename or delete identities automatically. Budget memory for one lookup key per user.
3. Apply the additive migration only after review. Compare every original column and relationship before releasing writes. SQLite rebuilds users for the required key, so the constrained role is added afterwards. Check constraints on the actual engine. MySQL and MariaDB DDL may commit partially.
4. Confirm all legacy users start as ordinary members without new verification or acceptance. Existing credential hashes stay unchanged until successful login. Bcrypt inputs over 72 bytes need recovery. Require fresh authentication and fresh reset links after the session and hashing transition.
5. On failure hold traffic, capture ledger and schema state, reconcile partial steps and use a reviewed forward repair or restore a verified consistent backup. The disposable down migration drops factors, grants, audit history and lifecycle data. It is unsafe for live recovery.

Hosting checks must include PHP Argon2id, key escrow, UTC and clock sync, strict SQL mode, transaction isolation, encrypted session storage, shared throttles, mail, log redaction and backup restore. No production migration, session modification or deployment is approved.

## Phase 03A · additive rollout

Retain all previous ledger names. Apply 2026_04_01_000002_create_identity_attempts before enabling the updated code. Confirm primary key uniqueness, writer locks and expiry index. The following 000003_index_sqlite_grants migration adds only an SQLite index. Its ledger entry is intentional on all engines. No user backfill, automatic cleanup or production migration is part of this amendment. Deploying mixed counter implementations could split budgets. Use a coordinated transition after approval.

Pre-existing pending requests keep the same signed URL and address digest. Opening a link previews only. The owner must submit the signed form, password and session CSRF token. A later request supersedes the previous proof. Expiry invalidates the signature after 60 minutes. At most one stale address and digest can remain per account until replaced or cleared on a security change. No retention deadline is inferred.
