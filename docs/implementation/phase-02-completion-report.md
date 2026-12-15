# Phase 02 • Public website and software catalogue

## Phase 02A amendment

[Closeout and acceptance](phase-02a-closeout-report.md) and [updated verification](../testing/phase-02a-test-report.md) supersede the original evidence below. The amendment adds strict-engine HTTP coverage, preserves failed enquiries, shows up to eight eligible listings, consolidates footer links and explains the planned Hub. The original Phase 02 record and captures remain available for comparison.

## A. Verdict

Implementation, visual review and technical review GO. Development merge CONDITIONAL GO after independent review, green CI and owner approval. Production and Phase 03 implementation NO-GO.

## B. Baseline

afhamsyafii/senangplatform PR #1 merged. Reviewed b23ba2f077597b058362cb8333ac81127d9e24a0 passed run 49455886961. Merge and main baseline 26bc4b807f0d389796351176ccbc648432d700d4 had identical tree content. Clean checkout, no intervening edits. Created feature/phase-02-public-website from origin/main. Final SHA and automatic workflow consumption are recorded in the draft PR and delivery report. No direct main changes.

[SP2-ODR-001](../governance/decisions/SP2-ODR-001.md) confirms the development baseline including main isolation. The original SRS SHA-256 remains 18262a9b330c764ef4376c64229810c4a2b8500eb06b1107f42ad39d5879ff6f.

## C–E. Review package

- [Design system](../design/public-design-system.md) and [information architecture](../design/public-information-architecture.md) cover responsive navigation, the SVG category concept, catalogue cards, forms, pricing, tutorial and FAQ interactions.
- [Public architecture](../architecture/public-website.md), [URL inventory](../operations/public-url-mapping.md) and [changed files](files.md) cover the guest journey and compatibility.
- [Catalogue](../architecture/catalogue-architecture.md), [eight application records](../content/application-content-inventory.md) and [approval register](../content/content-approval-register.md) distinguish observed products from current publication and authorised links.

## F–I. Technical review

[Verification evidence](../testing/phase-02-test-report.md) covers 93 tests, 666 assertions, 189 database checks, responsive flows, CSP, security, accessibility, indexing and local lab observations. No migration or new registry. Production configuration and provider endpoints remain unverified.

## J. Screenshot index

[All captures](../testing/phase-02-screenshots/) show the actual site with disposable synthetic records. The category illustration is conceptual. No functional Hub is shown.

|Surface|Desktop|Mobile|
|---|---|---|
|home|[1440 px](../testing/phase-02-screenshots/home-1440.png)|[375 px](../testing/phase-02-screenshots/home-375.png)|
|catalogue|[1440 px](../testing/phase-02-screenshots/catalogue-1440.png)|[375 px](../testing/phase-02-screenshots/catalogue-375.png)|
|detail|[1440 px](../testing/phase-02-screenshots/detail-1440.png)|[375 px](../testing/phase-02-screenshots/detail-375.png)|
|solutions|[1440 px](../testing/phase-02-screenshots/solutions-1440.png)|[375 px](../testing/phase-02-screenshots/solutions-375.png)|
|about|[1440 px](../testing/phase-02-screenshots/about-1440.png)|[375 px](../testing/phase-02-screenshots/about-375.png)|
|knowledge|[1440 px](../testing/phase-02-screenshots/knowledge-1440.png)|[375 px](../testing/phase-02-screenshots/knowledge-375.png)|
|faq|[1440 px](../testing/phase-02-screenshots/faq-1440.png)|[375 px](../testing/phase-02-screenshots/faq-375.png)|
|contact|[1440 px](../testing/phase-02-screenshots/contact-1440.png)|[375 px](../testing/phase-02-screenshots/contact-375.png)|
|empty|[1440 px](../testing/phase-02-screenshots/empty-1440.png)|[375 px](../testing/phase-02-screenshots/empty-375.png)|
|empty-search|[1440 px](../testing/phase-02-screenshots/empty-search-1440.png)|[375 px](../testing/phase-02-screenshots/empty-search-375.png)|
|videos|[1440 px](../testing/phase-02-screenshots/videos-1440.png)|[375 px](../testing/phase-02-screenshots/videos-375.png)|
|page|[1440 px](../testing/phase-02-screenshots/page-1440.png)|[375 px](../testing/phase-02-screenshots/page-375.png)|

[Mobile navigation](../testing/phase-02-screenshots/menu-375.png) and [tutorial dialog](../testing/phase-02-screenshots/modal-375.png). The pending website state is visible on both detail views.

## K. Acceptance checklist

|ID|Criterion|Status|Evidence|
|---|---|---|---|
|AC-02-01|PR #1 merge and approved main baseline verified.|PASS|PR #1 merge and tree comparison|
|AC-02-02|Owner decision record SP2-ODR-001 preserved.|PASS|Signed-off development scope recorded separately|
|AC-02-03|Original SRS checksum unchanged.|PASS|SHA-256 checked|
|AC-02-04|Phase 02 isolated in an authorised feature branch.|PASS|Branch based on 26bc4b8|
|AC-02-05|Consistent public visual design system implemented.|PASS|Local Figtree, navy and blue tokens|
|AC-02-06|Reusable public layout and components established.|PASS|Shared site components|
|AC-02-07|Responsive header and mobile navigation functional.|PASS|Menu, Escape and focus tests|
|AC-02-08|Footer contains verified and safe information.|PASS|Operator attribution, visible menus and approved channels only|
|AC-02-09|Public homepage redesigned.|PASS|Hero, live preview and use cases|
|AC-02-10|Ecosystem positioning communicates current capabilities accurately.|PASS|Independent provider and account explanations|
|AC-02-11|Active applications rendered dynamically.|PASS|Active IDs only|
|AC-02-12|Empty catalogue handled safely.|PASS|Empty browser and Pest fixtures|
|AC-02-13|Senang Hub clearly presented as a future capability.|PASS|Future release label with no registration action|
|AC-02-14|Public directory available without authentication.|PASS|Guest GET tested|
|AC-02-15|Search functional and validated.|PASS|Name, overview, category and literal wildcard cases|
|AC-02-16|Category filtering functional.|PASS|Categories and combinations checked|
|AC-02-17|Sorting deterministic and validated.|PASS|Allowlisted sort and ID tie break|
|AC-02-18|Pagination functional.|PASS|12 records per page and query retention|
|AC-02-19|Empty search and filter states functional.|PASS|Search, category and reset tests|
|AC-02-20|Inactive and unpublished applications excluded.|PASS|Hidden products absent from search, metadata and direct routes|
|AC-02-21|Published platform detail pages functional.|PASS|Published detail and missing slug cases|
|AC-02-22|Existing features, pricing and tutorials preserved where available.|PASS|Active features, both prices and video player|
|AC-02-23|Missing content handled without fabrication.|PASS|Generic initials and contact fallback|
|AC-02-24|Related applications restricted to published content.|PASS|Same category active records excluding self|
|AC-02-25|Unapproved external destinations safely unavailable.|PASS|Exact product approval tested separately from editorial|
|AC-02-26|Business solutions page functional.|PASS|Filtered links and published use cases|
|AC-02-27|About page functional.|PASS|About and operator attribution|
|AC-02-28|Knowledge Centre functional.|PASS|Published topic and platform filters|
|AC-02-29|FAQ page functional.|PASS|Native disclosures tested by keyboard|
|AC-02-30|Contact page redesigned without weakening security.|PASS|ContactRequest and verification controls retained|
|AC-02-31|Legacy public page and tutorial routes preserved.|PASS|CMS and grouped videos checked|
|AC-02-32|Legal content accurately reflects publication approval status.|PASS|No approved aliases or fabricated policies|
|AC-02-33|HTML sanitisation preserved.|PASS|EditorialHtml regression on CMS and detail|
|AC-02-34|Safe destination policies preserved.|PASS|Destination allowlist and unsafe URL tests|
|AC-02-35|CSP covers applicable new public routes.|PASS|Browser CSP and simulated production checks|
|AC-02-36|Public registration remains disabled.|PASS|Registration 404 and no signup CTA|
|AC-02-37|Administrative access remains denied.|PASS|Authenticated administrative denial|
|AC-02-38|Existing personal authentication remains functional.|PASS|Login and profile verified in all engines|
|AC-02-39|Visitor tracking remains disabled.|PASS|Visit count unchanged|
|AC-02-40|SSO and managed launch remain unimplemented and unavailable.|PASS|Missing launcher, Hub and SSO routes|
|AC-02-41|Page metadata and canonical URLs verified.|PASS|Unique titles and trusted canonical tests|
|AC-02-42|Sitemap excludes private and inactive content.|PASS|Published sitemap and deleted-page tests|
|AC-02-43|Responsive verification completed.|PASS|15 primary combinations and additional Chromium widths|
|AC-02-44|Keyboard and accessibility smoke checks completed.|PASS|Focus, disclosure, modal and axe checks|
|AC-02-45|Performance measured or appropriately qualified.|PASS|Local LCP and layout shift observations only|
|AC-02-46|All applicable automated tests pass.|PASS|93 tests and 666 assertions|
|AC-02-47|Frontend production build passes.|PASS|Vite 70 modules|
|AC-02-48|Dependency and static analysis checks reviewed.|PASS|Expanded PHPStan, Pint and clean dependency audits|
|AC-02-49|Database compatibility verified within documented scope.|PASS|63 checks on each of three disposable engines|
|AC-02-50|SRS traceability updated.|PASS|73 traceability IDs retained|
|AC-02-51|Actual screenshots and test evidence provided.|PASS|26 Chromium screenshots|
|AC-02-52|Remaining content, destination and hosting approvals documented.|PASS|Content and destination registers, deployment checklist|
|AC-02-53|Draft pull request created or delivery blocker documented.|PASS|Draft PR and final SHA recorded in delivery message|
|AC-02-54|No unauthorised changes to main.|PASS|Feature branch only|
|AC-02-55|No production deployment or subsequent-phase activation.|PASS|No release or later-phase features|

## L. Traceability

[73 requirements and acceptance scenarios](requirements-traceability.md) retained. PUB-02 implemented. PUB-01, PUB-03, PUB-04 and PUB-05 remain partial against the full SRS. Registration, verified content and full CMS publishing are deferred. Public destination enforcement is conditional on actual approvals. UAT-01, UAT-08 and UAT-10 cover the public subset only.

## M. Owner decisions

Review [outstanding approvals](../assessment/owner-decisions.md), product identity, content, screenshots, pricing, brand assets, destinations, privacy, legal, retention, contact configuration, operational readiness and [hosting gates](../operations/deployment.md). Keep staff access locked and the live site unchanged.

## N. Next phase

Recommend Phase 03 — Central Authentication & Identity after independent acceptance and explicit approval. Decide registration terms, verification and recovery policy, session revocation, privileged bootstrap and MFA, identity migration and privacy responsibilities first. No identity rollout or deployment is authorised here.
