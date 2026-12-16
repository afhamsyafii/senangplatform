# Application registry

[SP2-ODR-003](../governance/decisions/SP2-ODR-003.md) keeps solutions.id as the application identity. PublicCatalogue still decides publication using active status and routable slugs. Pricing, features, tutorials, URLs and existing IDs are untouched. The migration 2026_04_03_000001_create_marketplace is additive and does no data import. An existing solution starts with no approved metadata or launch path.

|Table|Scope and integrity|
|---|---|
|destination_versions|One row per proposal. ID, solution, slug snapshot, provider display label, access code, immutable JSON text, proposer and UTC submission. Review adds status, reviewer, time and seal. Composite unique solution and version key.|
|registry_state|At most one current pointer per solution. Composite foreign key prevents cross-product pointers. Availability is separate from publication.|
|registry_actions|Append-only through the service. Staff ID, version, content digest, action and UTC time. Denials also use restricted identity audit.|
|user_applications|Unique member and solution pair, save time and favourite flag.|
|launch_events|One committed redirect decision per row. Composite solution/version reference and member/solution/time index.|

Foreign keys restrict deletion. No cascading loss of evidence is authorised. A future deletion procedure must handle these dependencies under approved policy. Down removes only the new tables in reverse dependency order and destroys their contents. Use only on disposable verification targets. Require recovery rehearsal before any future shared migration.

## Catalogue reads

No reliable provider identifier exists across products. An independently reviewed display label is sufficient for filtering. Identical labels are grouped without asserting corporate identity. Access is website, account or unknown. No inferred ownership, activation or subscription. Existing alphabetical sorts use ID tie breaks. The default is ID order. Provider choices come only from current approved published rows. Empty category discovery maps to a separate uncategorised query. Saved lists use the current member join. Card eligibility checks fetch version rows in one batch.

Search retains bound, literal INSTR comparisons across the supported engines. The stored rich description can match markup as in Phase 04. A portable plain-text index would need an approved backfill and synchronisation on all legacy edits. Display excerpts are sanitised and escaped. Hub detail removes editorial anchors and excludes product pricing links. Public informational links continue to use Destination independently.

See [approval lifecycle](../security/destination-approval.md), [launcher](application-launcher.md) and [personal collections](saved-applications.md).
