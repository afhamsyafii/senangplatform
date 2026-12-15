# Operating checklist • deployment prohibited in Phase 01

See README for isolated development. CI uses generated keys, in-memory SQLite and disposable files. Staging must have separate DB, keys, test mail sink, synthetic data and production-equivalent TLS and workers. Never share live credentials or import production records for testing.

## Hosting compatibility

All production items unverified. Public HTTPS alone does not confirm origin settings. Require owner evidence for each:

- [ ] PHP CLI and web versions/extensions, current Composer, Node 24 build runner, SSH or equivalent restricted console, release directory and symlink restrictions.
- [ ] MySQL/MariaDB version, InnoDB, utf8mb4, migration privileges, storage space, backup export and restore access. Validate FK order and migration ledger first.
- [ ] Document root restricted to public/, dotfile denial, no execution of uploads, private storage, writable storage and bootstrap/cache only for runtime. Verify file ownership and persistence.
- [ ] HTTPS, canonical host, trusted proxy IPs, forwarded header handling, environment injection, secret rotation, separate staging, log redaction and monitoring.
- [ ] Cron, supervised queue workers, permitted outbound connections, verified SMTP sender, bounce handling, CAPTCHA configuration, data locality and deployment restrictions.

## Future release procedure

After explicit approval, verify commit, locks and audits. Build npm ci and npm run build in CI. Install Composer production dependencies with --no-dev --prefer-dist --optimize-autoloader. Keep environment, DB and storage outside immutable releases. Require APP_ENV=production, APP_DEBUG=false, HTTPS APP_URL, unique protected APP_KEY, least privilege DB credentials, persistent sessions/cache/queues and non-log transactional mail. Restrict proxies to verified addresses only. Never rotate keys as part of routine deploys.

In staging inspect migrate:status and SQL preview, verify backup restore and apply only reviewed compatible forward migrations. Never run fresh, wipe or blanket rollback on existing data. Verify configuration and route cache, static files, error pages, /up, public pages, admin denial and mail sink. Confirm workers handle retries idempotently and restart on release. Run schedule:run every minute only for approved jobs. Monitor latency, 5xx, failed jobs, disk and certificate expiry. Arrange maintenance window, drain workers, switch immutable release and smoke test before reopening.

## Backup, restore and rollback

Proposed daily encrypted DB and persistent file backups, separate restricted key storage, off-host copies, integrity checks and 30-day retention subject to approval. Target RPO 24h and RTO 4h are unverified. Restore to isolated infrastructure with outbound mail and queues disabled. Verify hashes, ledger, counts, foreign keys, files and application smoke tests. Time recovery, document gaps and obtain sign-off before any cutover. Rehearse regularly and after schema changes.

On failures freeze writes, stop workers, preserve evidence and switch back to the previous compatible code and asset release. Clear stale caches, restore prior config securely and restart workers. If data changed incompatibly, reconcile post-backup writes and obtain owner approval for a tested forward repair or point-in-time recovery. Never rely on destructive down migrations. Follow security incident procedure for suspected compromise.

## Phase 01B pre-merge isolation check
**Phase 02 update** — The owner confirmed on 15 December 2026 in [SP2-ODR-001](../governance/decisions/SP2-ODR-001.md) that main cannot deploy automatically. The historical isolation condition below is satisfied for development. This is an owner confirmation. External configuration was not inspected independently. Production deployment remains prohibited.

Reviewed main at 703420755ae95baeb33e0ad77f99a1c1698ac88f. The tracked tree, scripts, configuration and documentation revealed no automatic release from main. The feature branch adds only .github/workflows/foundation.yml, a pull_request check targeting main with contents read permission and a single verify job. GitHub reported zero deployment records. The integration received HTTP 403 for repository hooks. Hosting dashboards and server jobs were outside this review.

**Block merge until the owner confirms external isolation.** Check Hostinger Git integration, webhooks, server-side pulls and cron, FTP sync, external CI and any other branch watchers. Record the branch mapping and confirm main cannot update the live site. Keep production unchanged.

## Laravel 13 compatibility gate

Verify PHP 8.4 and extensions against the locked packages on both CLI and web hosts. Run Composer platform checks in an isolated release rehearsal. Verify the actual database engine, schema and complete ledger against [database evidence](database-compatibility.md). Partial histories and drift require individual reconciliation before migration.

Keep the same APP_KEY, APP_NAME, session driver, encryption setting, cookie name and scope, cache prefixes and trusted storage. Session payloads remain PHP serialized. Restrict write access to session storage. Test continuity with synthetic sessions in staging. The Laravel 13 skeleton's JSON format would invalidate existing sessions. Schedule any conversion separately with a payload review, owner approval, user notice and planned reauthentication. Never generate a replacement key during an upgrade. Confirm cache consumers use scalar or array payloads before cutover. Test HTTPS and forwarded headers at the actual edge. No proxy trust was added.
