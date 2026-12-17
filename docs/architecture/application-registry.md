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

## Phase 05A integrity boundary

Previously, the catalogue trusted joined version columns based on status and pointer alone. A changed provider could remain searchable while launch failed. Registry::versions now retrieves the version with the proposing and approving actors' original action digests and excludes recorded revocations. Registry::reviewed checks solution ownership, current slug, approved state, distinct reviewer, review time, both digests, current-key HMAC, valid proposal schema and agreement with its provider and access fields. Missing evidence yields unknown metadata. Registry::target adds the stricter test and destination policy. Only the current enabled pointer can dispatch.

Marketplace::filter scans only current approved pointers for published products in keyset batches of 100. It collects reviewed provider choices and matching version IDs for requested fields. Unknown means a missing pointer or the complement of trusted non-null values for that field. DiscoveryController applies these SQL predicates before count and LIMIT within the same read transaction. Marketplace::prepare verifies each returned batch with one evidence query, including collections, recent rows and details. There is no cross-request cache, secondary catalogue or write on read.

For P eligible pointers, validation costs O(P) per directory request. Memory includes a batch, distinct labels and selected ID sets, with SQL length proportional to selected IDs. Indexed action lookups use registry_evidence. This trades CPU for fresh global options and accurate totals. Reassess with realistic volume before rollout. A larger projection would need transactional invalidation on evidence, pointer, identity and key changes. Read consistency assumes the tested engine isolation settings. A displayed action never authorises a subsequent request.
