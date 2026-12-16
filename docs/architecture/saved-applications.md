# Saved applications and favourites

The approved semantics are in [SP2-ODR-003-04](../governance/decisions/SP2-ODR-003.md). Each request expresses a desired state. A member lock serialises writes, including the first insert. The composite primary key enforces uniqueness. PUT also locks and checks the published solution. DELETE scopes the operation to the current member even after publication changes.

|Operation|Absent|Saved|Favourite|
|---|---|---|---|
|Save|Saved|Saved|Favourite|
|Favourite|Favourite|Favourite|Favourite|
|Unfavourite|Absent|Saved|Saved|
|Remove|Absent|Absent|Absent|

The last serialised operation decides conflicting requests. A repeat save preserves the original timestamp. List counts and filters include published items only. If publication ends the relationship is retained. My Applications presents a generic removal form for the owner's unavailable entry, without title, category, provider, description or launch link. Removal is idempotent and does not disclose whether another member has a record.

Favourites are a filtered collection. The overview separates favourites from other saves. Recent redirects may also include a saved item. Discovery excludes saved and previewed recent items. None of these choices confers entitlement, links an account or feeds popularity or personalisation.
