# Public URL inventory and compatibility

|Path|Behaviour|
|---|---|
|/|Retained. Catalogue preview and ecosystem overview|
|/platforms|New paginated directory. q, category, sort and page|
|/platforms/{slug}|New product detail. Features and prices moved here|
|/solutions|New use cases by stored category|
|/about|New company and ecosystem introduction|
|/knowledge-centre|New video directory. q, topic, platform and page|
|/faq|New repository-managed questions|
|/contact|Single 301 to /contact-us|
|/contact-us|Retained GET and throttled CSRF-protected POST|
|/page/{slug}|Retained active CMS content excluding deleted rows|
|/{slug}/videos|Retained active platform tutorials|
|/login, /profile, /dashboard|Existing central login and protected personal profile flow|
|/sitemap.xml, /robots.txt|Generated from named routes and environment|
|/privacy, /terms|No approved aliases. 404 pending legal approval|
|/register, /hub, /sso|Disabled or absent. No launcher|

All discovery routes are GET with HEAD support. Hidden and absent detail pages return 404. No automatic slug rewrites. Check the deployed slug inventory before any redirect changes. Public CMS pages remain under their original prefix, including any independently published policy content. Reserved segments protect privileged, account and asset paths. See [indexing policy](../architecture/public-website.md).
