# Hub route and assurance matrix

All nineteen routes have the web stack, Laravel authentication, IdentitySession and verified email. Read routes also support HEAD. All writes require web request-forgery protection. Per-account budgets reset after 60 seconds. Setup and preference writes share 12. Collection writes share 40. Launch allows 12 and clearing allows 6.

|Method|Path|Route|Additional condition or effect|
|---|---|---|---|
|GET|/hub/my-apps|hub.library|Own library|
|GET|/hub/favourites|hub.favourites|Own favourites|
|GET|/hub/recent|hub.recent|Own latest redirects|
|PUT|/hub/apps/{application}/saved|hub.save|Save visible application|
|DELETE|/hub/apps/{application}/saved|hub.remove|Remove own record|
|PUT|/hub/apps/{application}/favourite|hub.favourite|Save and star visible application|
|DELETE|/hub/apps/{application}/favourite|hub.unfavourite|Preserve save|
|POST|/hub/apps/{application}/launch|hub.launch|Recheck locked grant and version before 303|
|DELETE|/hub/recent|hub.clear|Confirmation and member lock|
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

WebBoundary adds private no-store, no-referrer, CSP and noindex on Hub responses. The exception reporter omits request data and SQL bindings. Hub markup has no public structured data or sitemap entries. The catalogue sanitiser and destination checks remain active. No tracking, legacy admin, public registration, real launch or federation is enabled. [Managed redirects](../architecture/application-launcher.md) require isolated synthetic approval. No registry management web routes exist.

## Dashboard and audit separation

Overview previews reuse the full cards' protected POST form. Favourite saves appear once across the two collection previews. Recent rows show latest redirect time and current eligibility. Hidden products remain excluded. A saved relationship grants no launch privilege.

Member history reads only scoped launch_events. No Hub, public, export or legacy administration route reads restricted launch decisions. Clearing removes the caller's personal history while identity_events and registry_actions survive. Internal application, version and member IDs can reveal associations. Future operational access requires explicit authorisation, purpose limits and retention review. No scheduled erasure or second member feed is enabled.

## Recommendation member routes

All routes below use auth, IdentitySession and verified. The canonical GET is permitted after login. Library actions accept only the fixed internal hub.recommendations return name in addition to their existing list. No return URL is accepted. Private responses retain no-store, noindex and the Hub CSP.

|Method and path|Scope|
|---|---|
|GET /hub/recommendations|Current member suggestions, personalisation control and paginated dismissals|
|PUT /hub/recommendations/{application}/dismissed|Own visible eligible suggestion. Duplicate is a no-op.|
|DELETE /hub/recommendations/{application}/dismissed|Restore own numeric reference including unpublished records|
|DELETE /hub/recommendations/dismissed|Clear only own dismissal set|
|PUT /hub/settings/recommendations|Set personalisation to the submitted 0 or 1 without changing preferences|

All writes require CSRF, a shared 30-operation account budget per window and a fresh locked session check. Query parameters and extra fields are refused. Identity comes from the grant. No member route changes taxonomy or weights. See [privacy](recommendation-privacy.md).
