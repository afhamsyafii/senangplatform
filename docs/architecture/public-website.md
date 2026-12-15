# Public website • Phase 02

The foundation merged through PR #1. Both 26bc4b807f0d389796351176ccbc648432d700d4 and reviewed b23ba2f077597b058362cb8333ac81127d9e24a0 resolve to tree b46385bab0318218daaefe01fbb7d8476a017127. The merge introduced no other tree changes. Legacy fixture 45f5ce4 remains an ancestor.

## Request path

Named web routes use the existing session and WebBoundary stack. HomeController selects a deterministic preview. DiscoveryRequest normalises and validates guest searches. DiscoveryController supplies the [catalogue](catalogue-architecture.md) and supporting collections. PublicIndexController emits XML and plain text. Blade renders semantic pages, metadata and local assets without Alpine on these surfaces. Authentication stays on the existing stack. See [route inventory](../operations/public-url-mapping.md).

The shared shell uses a typographic brand, fixed primary links and a secondary footer composed by PublicNavigation. Only visible footer menus contribute legacy items. A header or sidebar placement does not grant footer placement. Stable menu and item order uses sort_order then ID. Hidden ancestors, cycles, missing pages and unrecognised destinations fail closed. Eligible links appear under Resources without empty group headings. Page references resolve through the published page ID first. URL-only entries must resolve to a published CMS path, the login path or an exactly approved external destination. A standard route already has a footer link, including Contact Us under Get in touch. Social and editorial URLs are deduplicated after approval. Duplicate labels on distinct pages gain parent or menu context, then a path if necessary. For example, /about remains About and the synthetic /page/about becomes About — Company. Original rows are unchanged. Company settings supply contact fields and approved channels. Gold-Cheers Holding (M) Sdn. Bhd. retains attribution.

## Security and indexing

- All discovery pages use the production script restriction even locally. Use built Vite assets. The only additional script paths allowed are the existing Google CAPTCHA paths. No new host or unsafe script source. Generic headers apply on errors too. Use HTTPS and independently validate proxy, storage and static asset headers in staging.
- Tutorial activation uses the existing player module and native dialog. No remote thumbnails, autoplay or credential exchange. Google CAPTCHA loads only with both settings. Its script version is provider-managed. Confirm consent, host, keys and outbound verification separately. ContactRequest, throttling, duplicate guard, persistence and safe notification outcome remain unchanged. The form does not echo message bodies.
- Metadata uses the configured origin, named route, slug and validated filters. Distinct result pages preserve page numbers. Search, sort and filter variants request no indexing. Open Graph and Twitter summary tags omit unverified imagery. The homepage includes inert JSON-LD for the site and its publisher. No inferred offers or ratings.
- The sitemap lists public static discovery pages, active details, active tutorial collections and visible CMS pages. No session pages or search combinations. Laravel serves robots.txt in place of the static allow-all file. Nonproduction returns Disallow and sends noindex headers. Require independent staging access control. Verify edge routing of robots.txt before release.

No production access, tracker, new CMS permissions, identity changes, launch or SSO. The [decision record](../governance/decisions/SP2-ODR-001.md) controls scope.
