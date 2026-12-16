# Senang Hub architecture

The workspace runs inside the existing Laravel web application. Blade renders the initial HTML. No browser token store, additional authentication guard, new user model or secondary catalogue is involved. See [route assurance](../security/hub-access-control.md) and [preferences](member-preferences.md).

## Request and rendering flow

1. The web routes include routes/hub.php. The identity middleware checks the current member and grant before any catalogue query. The shared layout renders a skip link, navigation, search, account menu and a single main region.
2. HubController reads at most one preference row for the current account. The overview combines the escaped account name, conditional setup banner, up to three products in ascending ID order, and email and authenticator status. Status comes from the admitted identity. Setup has no effect on entitlement or ranking.
3. PublicCatalogue is authoritative for visible solutions and tutorials. DiscoveryController serves both public and protected views. The directory uses parameterised literal INSTR matching on name, overview, category and, inside the Hub, stored description. This can match markup. Case folding follows the engine. Category is exact, page size 12, order by ID or name with ID as tie breaker. Only validated filters survive pagination. An invalid request returns 422. A failed directory query returns the existing 503 response.
4. Detail requests constrain the slug, eager load active features and pricing, and fetch up to three published tutorials and four same-category alternatives. Cards use local approved images or initials and link internally. EditorialHtml filters rich content. Destination gates logos and product URLs. No per-card relationship queries. Discover groups visible rows by ordered category, 12 groups per page.
5. Account settings links to existing identity controllers. Preferences use their own transactional service. No password, MFA or session operations move into that service.

## Extension boundaries

Provider and access filters require reliable Phase 05 catalogue fields. A future managed launch would require fresh server-side access and destination approval. Saved state and history need independent ownership, uniqueness and privacy rules. Phase 06 may consider explicit preferences only after approval. Announcements need a governed Phase 07/08 source. There are no placeholder routes or data stores for these features.
