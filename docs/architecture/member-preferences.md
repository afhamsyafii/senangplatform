# Member preferences

The additive migration 2026_04_02_000001_create_member_preferences keeps optional workspace data out of the identity record. Existing users need no backfill. The primary key user_id also references users.id with restricted deletion. A future deletion process must address dependent data under approved retention rules.

|Field|Meaning|
|---|---|
|purpose, industry, organisation_size|Nullable strings up to 40 characters. Stable IDs map to translatable labels in MemberPreferences::OPTIONS.|
|interests|Nullable JSON. Forms accept a list of up to seven allowed IDs. The service writes a deduplicated array. Null reads as an empty selection.|
|skipped_at, completed_at|Nullable UTC times. No row means untouched. Skip records a resumable state. A save clears the skip marker and preserves first completion. A delayed skip cannot undo completion.|
|created_at, updated_at|UTC. The form presents the last update in Asia/Kuala_Lumpur.|

All choices are optional. The form submits the whole selection, so omitted choices clear prior values. Saving an empty form removes optional information and retains setup status. The taxonomy is a development proposal. No behavioural inference, external credentials, entitlement decisions or sensitive demographic fields.

Reads are scoped to the authenticated user. Writes lock the user before reading or creating the extension, validate the current grant again, and update or insert only selected fields. A simultaneous save serialises on the parent or SQLite writer. Last successful form wins as a unit. A primary key prevents duplicate creation.

Run the guarded [disposable tests](../testing/phase-04-test-report.md) before review. Down drops this table and loses preferences. Rehearse recovery with backups before any future shared migration. Production schema changes and retention choices remain closed.
