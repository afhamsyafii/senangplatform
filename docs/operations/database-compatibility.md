# Phase 01A database compatibility

ADR-005 amendment. Retain all 14 migration names and the completed schema. The earlier menu_items migration creates the nullable page_id column and the earlier solution_videos migration creates required category_id. The later pages and video_categories migrations attach their respective constraints after parent creation. Their down methods detach those keys before dropping parents. The solutions inverse now drops the table, including its content, **only for disposable resets**. Five historical bodies changed. No ledger edits, renames, new tables, blanket integrity override or exception suppression. A new repair migration alone could never run on a strict engine that stops before reaching it.

## Dependency audit

|Migration group|Dependencies and inverse|
|---|---|
|Users, resets, sessions|Unique email, reset email PK, indexed optional session user and activity without FK. Independent drops.|
|Cache, locks, jobs, batches, failures|Key primaries, indexed expiry and queue scheduling, unique failure UUID. Independent drops.|
|Solutions, features, plans|Unique slug and category/status indexes. Both children cascade from solution. Reverse order removes children before parent.|
|Company, contacts, visits|Independent identity keys. No visit tracking resumed.|
|Menus, menu items, pages|Menu and nested parent cascade, page deletion nulls page_id. Unique page slug. Remove page constraint first.|
|Solution videos, video categories|Both solution and category cascade. Unique category slug. Remove category constraint before parent.|

Indexes created by the engine for FKs can differ. SQLite may rebuild child tables during ALTER. Compare constraints and data, not engine-specific index names. Do not serve traffic partway through a migration.

## Verification

Run from the repository root with a full Git history, PHP with pdo_sqlite and pdo_mysql, Bash, OpenSSL and Docker. Each command starts empty. No host database argument is supported.

```bash
bash tests/Database/verify.sh sqlite
bash tests/Database/verify.sh mysql:8.4
bash tests/Database/verify.sh mariadb:11.4
```

|Engine tested|Fresh 14|Complete reset|Reapply 14|Populated upgrade twice|Integrity and transactions|
|---|---|---|---|---|---|
|SQLite 3.46.1|PASS|PASS|PASS|PASS|PASS|
|MySQL 8.4.13|PASS|PASS|PASS|PASS|PASS|
|MariaDB 11.4.14|PASS|PASS|PASS|PASS|PASS|

Each returned 0 with 63 checks. Image digest prefixes 2eefa3710282 and 221c31c85c22 respectively. Containers use generated disposable credentials and random loopback ports. Both removed on exit. Strict engines are representative LTS lines. Actual hosting version, privileges, collation, SQL modes, scale and restore performance remain unknown.

Each test migrates a clean schema, inserts related rows, resets all tables via the ledger and reapplies. After a second reset it loads previous migration bodies directly from 45f5ce4. SQLite uses original order. MySQL and MariaDB create each affected parent first to model a **completed** valid prior schema. The defective ordering cannot produce that state on strict engines. Historical fixtures use separate batches and original identifiers, without manual ledger writes. The test compares sorted ledger names, tables and FK counts. It compares all ordered fixture rows before and after two migrate calls including IDs, text and links (13 rows across 12 tables). It checks duplicate email, invalid page/category references, nulling, nested and dependent cascades and transaction rollback. This exercise does not certify an unknown production ledger.
