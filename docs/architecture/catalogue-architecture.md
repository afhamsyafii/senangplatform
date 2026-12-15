# Catalogue architecture

## Authority and publication

The merged application already had solutions with stable primary keys, slugs, category strings, overview, rich description, logo paths, badges, website observations and active/inactive status. Features, plans and videos reference the same IDs. No second registry, seed, schema, status or migration change was needed.

PublicCatalogue restricts publication to active records with a routable single-segment slug and excludes reserved product routes. The slug guard uses SQLite GLOB or MySQL/MariaDB REGEXP. Inventory nonstandard slugs before release and explicitly map exceptions. Products have no separate draft flag. Public pages require is_active and a null deleted_at, correcting the former active-only check. Features and plans have independent active checks. Videos must also have an eligible parent. Topic options derive from visible videos. Missing media displays an unavailable state. Related products share the stored category and exclude the current ID.

## Retrieval

Home takes the first eight eligible IDs, with no popularity ranking. Directory categories are distinct existing values. The proposed inventory labels do not overwrite editorial data. Search squishes whitespace, limits the query to 100 characters and uses bound literal INSTR with LOWER on name, plain overview and category. Case folding follows the engine, especially for non-ASCII text. There is no keyword field. Sort defaults to ID, or name with ID as the tie-breaker. Page size is 12. Invalid query shapes return 422. Directory query failures have a neutral 503 view. A general storage outage can still require upstream maintenance handling.

Knowledge search covers published titles and descriptions with topic and platform filters. Product details eager-load children. Video queries load associated platform and topic in batches. No application result cache. Distinct categories, solutions grouping, navigation and sitemap assume a small catalogue. Profile and paginate these collections if volume grows.

## Content boundaries

EditorialHtml sanitises existing rich product and CMS fields at render time. Other data uses escaped text. Only safe local raster logos with existing files render, with an initial fallback. Active plans show only stored amounts by billing period. Missing prices route to enquiries. External plan links use product-specific approval. Internal enquiries use the named contact route. The detail view replaces the former homepage pricing and feature carousel. It carries the same content and protections.

Future registry work should reference existing solution IDs. Introduce versioned publication snapshots, category and tag relations only when editorial requirements warrant them. Bind independently reviewed destinations to a product and immutable URL version. Keep provider capabilities separate. No access entitlements follow from publication.
