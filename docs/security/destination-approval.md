# Independent destination review

[Owner policy](../governance/decisions/SP2-ODR-003.md) requires different proposing and approving identities. No single-owner exception exists. The engineering implementation uses a private interactive development console to avoid opening the legacy administrator interface.

Use php artisan registry:manage ACTION ACTOR_ID SOLUTION_ID in an isolated local or testing terminal with synthetic identities. Password and fresh TOTP are prompted privately. Never put credentials in command arguments, evidence or screenshots. The account must be active, verified and enrolled. The console reserves five attempts per actor per five minutes. Reuse of a consumed code fails. A synthetic user must wait for a fresh period between operations.

|Action|Permission|Effect|
|---|---|---|
|propose|Application manager or super administrator|Create pending version. Enter optional provider and access code website or account, official website, optional login, registration and support URLs, launch URL, evidence reference and reason.|
|inspect|Application manager, security administrator or super administrator|Read versions, reviewed evidence, current state, action history and digest.|
|approve or reject|Security administrator or super administrator, different from proposer|Supply the version ID and exact inspected digest. Only a pending version can be decided.|
|activate|Independent security administrator or super administrator|Requires the current product and every test gate. Switch the pointer explicitly.|
|maintenance or disable|Security administrator or super administrator|Block the current pointer while retaining review.|
|revoke|Security administrator or super administrator|Invalidate that approval permanently and clear its pointer if current.|

Recompute SHA-256 over version, solution, slug, proposer, submission time, provider, access and exact proposal bytes. Compare with submission evidence and reviewer input. Seal that digest plus reviewer and review time with the application key. Recheck at activation and launch. Key changes invalidate seals. A change requires another proposal. A first approval can display metadata with launch unavailable. Pending replacements never displace the current version. Revocation never silently falls back to a previous version.

Review must verify authority, intended use, exact path and absence of secrets. Store evidence references only. Real destination verification, staff designation, independent review, privacy, retention and activation decisions remain outstanding. See [register](../content/application-destination-register.md) and [emergency disable](../operations/application-emergency-disable.md).

## Seal invalidation

Member rendering, filters, activation and launch use the same reviewed evidence. Only the current application key verifies a seal. Encryption fallback keys grant no approval. A key change can suppress historical labels and block an enabled pointer. Preserve proposal bytes, recorded digests, decisions and original seals. Never update a seal in place, infer consent from a prior status or bypass reviewer separation. Follow [recovery](../operations/application-emergency-disable.md) under explicit operational authority.
