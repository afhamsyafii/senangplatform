# Hub route and assurance matrix

All ten routes have the web stack, Laravel authentication, IdentitySession and verified email. Read routes also support HEAD. Writes additionally require web request-forgery protection and share a database-backed limit of 12 per account per 60 seconds.

|Method|Path|Route|Additional condition or effect|
|---|---|---|---|
|GET|/hub|hub.overview|Current member only|
|GET|/hub/apps|hub.apps|Validated directory filters|
|GET|/hub/apps/{slug}|hub.detail|Routable published solution or 404|
|GET|/hub/discover|hub.discover|Published category counts|
|GET|/hub/settings|hub.settings|Links only|
|GET|/hub/onboarding|hub.onboarding|Own optional form|
|GET|/hub/settings/preferences|hub.preferences|Own saved choices|
|POST|/hub/onboarding|hub.complete|Locked completion|
|POST|/hub/onboarding/skip|hub.skip|Locked skip|
|PATCH|/hub/settings/preferences|hub.update|Locked replacement|

Guests and incomplete challenges go to sign in. The grant must belong to the account, match its current version and meet enrolled MFA requirements. Staff require verified email and MFA. Member and staff idle limits remain 120 and 30 minutes. Invalid, suspended, revoked or expired identities lose access. Pending deletion blocks the workspace with 403. Unverified members go to verification and retain permitted profile maintenance.

Only exact generated internal URLs are accepted as continuations. Dynamic detail paths also require a published slug. Queries, foreign origins, protocol-relative and malformed paths fall back via /dashboard to /hub for verified members or /profile otherwise. Pending deletion returns to the restricted profile. Existing verification, security, MFA setup and password confirmation controls remain in force. Sign out uses POST /logout.

MemberPreferences rechecks eligibility, verification, grant and deletion inside the write transaction. A client cannot choose the owner or write role or timestamp fields. Existing sensitive operations remain under Phase 03 reauthentication. The public header checks grant validity and eligibility independently of presentation.

WebBoundary adds private no-store, no-referrer, CSP and noindex on Hub responses. The exception reporter omits request data and SQL bindings. Hub markup has no public structured data or sitemap entries. The catalogue sanitiser and destination checks remain active. No tracking, legacy admin, public registration, managed launch or federation is enabled.
