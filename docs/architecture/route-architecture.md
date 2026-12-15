# Route contract

Current entry points are routes/web.php and routes/auth.php. Public home, pages.show (/page/{slug}), solutions.videos (/{slug}/videos), contact and throttled contact.store (/contact-us) preserve catalogue paths. Video slugs use lowercase letters, digits and hyphens. Check historical slugs and map exceptions before release. Static pages require active records. /up returns JSON. Registration GET and POST are disabled by default. Existing guest login, forgot-password and reset-password/{token} forms remain, with signed verification, password confirmation and POST logout. Legacy account flows are incomplete against Phase 03.

Authenticated /dashboard redirects to /profile (GET, PATCH, DELETE), scoped to the current user. Old /admin/profile GET is behind the closed admin gate. Point clients to /profile after review. Old writes are retired, never redirect unsafe methods. Admin dashboard, solutions, videos, pricing, users, company settings, navigation, pages and contacts remain registered behind auth and can:access-admin. This intentionally stops legacy staff access. No one receives a bypass. Require approved bootstrap, MFA and policies before reopening.

|Reserved surface|Paths and future enforcement|
|---|---|
|Public|/platforms, /platforms/{slug}, /solutions, /faq, /contact, /privacy, /terms. Keep existing paths until tested permanent GET redirects and SEO mapping are approved.|
|Identity|/login, /register, /forgot-password, /reset-password, /verify-email, /mfa. Guest limits, signed tokens, recent authentication and revocation.|
|Hub|/hub and /hub/{apps,apps/{slug},favourites,recent,discover,support,settings}. Verified active member and per-record ownership.|
|Launch|POST /hub/apps/{id}/launch. CSRF, rate limit and server-side version resolution only.|
|Staff|/admin and /admin/{users,apps,categories,content,recommendations,support,roles,audit,settings}. MFA, explicit capability and object policy.|

Use public.*, hub.*, admin.* names for new groups. Keep legacy names where referenced. GET/HEAD read, POST create/action, PATCH update, DELETE remove. Validate slugs and route bindings. Return login redirect or JSON 401 for unauthenticated requests, 403 denied, 404 hidden/missing, 419 expired CSRF, 422 invalid JSON input, 429 throttled, generic 5xx. Never include exception details in production.
