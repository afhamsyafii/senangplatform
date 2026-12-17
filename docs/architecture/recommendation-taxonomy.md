# Governed application tags

MemberPreferences::OPTIONS is the sole vocabulary. Seven interests are finance, productivity, commerce, networking, training, community and care. Six industries are education, retail, technology, services, nonprofit and other. Labels come from the Phase 04 options. Purpose and organisation size are excluded. Public categories, names, marketing text and past URLs provide no tag authority.

Each recommendation_mappings row is an immutable revision for an existing solutions.id with the exact current slug, two short JSON lists of unique identifiers, featured flag, integer order from 0 through 1,000,000, retirement state, actor and UTC time. Closed, short lists permit atomic replacement without a competing dictionary. Writes and reads validate both lists. Individual JSON elements have no SQL foreign keys. Unknown identifiers invalidate that revision. Changes to the vocabulary need compatibility review, new owner authority and explicit remapping. Product and actor references restrict deletion.

The highest ID for the product is authoritative. Under the product lock a change must cite the latest revision, initially zero. A replacement can remove tags, reorder or clear featured status. Retirement appends a tombstone. Reassignment requires explicit revisions on the affected products. History remains available for inspection. These rows give no destination, identity, subscription or access authority. The database and authorised operators remain a trust boundary.

Only isolated testing accepts mapping writes. [The real product register](../content/application-recommendation-register.md) has no approved entries. A future control surface must preserve review, authorisation, revision checks and audit evidence. Category management remains separate.
