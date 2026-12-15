# Modular monolith

One Laravel deployment keeps the existing site and data intact. Today public requests cross WebBoundary, web middleware and named routes into controllers and Blade. Eloquent accesses the relational store. Login uses session authentication, personal actions derive the subject from the request, and the access-admin gate denies everyone. /up only reports process liveness. No Hub, launch service or federation runs.

## System context and trust

```mermaid
flowchart LR
 G[Guest] --> HTTP[Server boundary]
 M[Member session] --> HTTP
 A[Staff session] --> HTTP
 HTTP --> Public[Public catalogue]
 HTTP --> Self[Own profile]
 HTTP --> Gate[Closed admin gate]
 Public --> DB[(Private database)]
 Self --> DB
 HTTP --> Files[Private storage]
 HTTP --> Workers[Queue and mail boundary]
 Public -. future approved browser redirect .-> External[Independent applications]
 HTTP -. future explicit trust .-> IdP[Identity provider]
 IdP -. scoped contract .-> Adapter[Integration services]
```

Do not carry permissions across boundaries. Browser input, uploads, provider claims, forwarded headers and queued payloads need validation at entry. Use least privilege for DB, files, worker and mail identities. Keep provider credentials off the browser and out of business records.

## Module boundaries and placement

|Owner|Responsibility and dependencies|
|---|---|
|Identity and Access|Local users, verification, sessions and policies. Supplies actor IDs only.|
|Profiles|Own account preferences. Uses identity, never assigns roles.|
|Catalogue|Publication, categories and immutable application versions. Supplies approved read models.|
|Launching|Checks identity and published version, records a decision, never grants provider access.|
|Recommendations|Reads preferences and active catalogue. Writes dismissals only.|
|Administration|Coordinates privileged use cases through other owners' policies.|
|Content|Pages, navigation, media and moderation separate from destination approval.|
|Support and Notifications|Own tickets and authorised message delivery respectively.|
|Audit and Governance|Append-only decisions, redacted events and approval history.|
|External Integrations|Own protocol adapters and verification metadata. Future organisations own memberships and subscriptions need separate contracts.|

Keep existing app/Models and migrations. Introduce app/Http/Controllers/{PublicSite,Hub,Admin} when extracting features. Validate with Http/Requests, delegate orchestration to Application/{Module}, pure rules to Domain/{Module}, resource checks to Policies, bindings to Providers and adapters to Infrastructure. Share IDs and small public operations, never another module's write queries. No repository wrapper for ordinary Eloquent reads. Move existing Blade queries into use cases as templates change.

## Interface conventions

Use resources/views/components/foundation-layout and empty-state for new public views. Profile demonstrates the same shell. Existing guest and gated admin layouts remain separate. Future Hub and admin navigation must reflect policies without replacing server checks. Reuse Blade input-label, text-input, input-error and button components. Use foundation.css tokens for surfaces, semantic states, typography, spacing, radius, shadow and focus. Existing blue palette is provisional. Stack at 44rem. English translation keys via __(), future ms translations. Require landmarks, one h1, labelled controls, linked errors, logical tab order and reduced motion. Verify WCAG 2.2 AA before claiming compliance.

See [routes](route-architecture.md), [data](data-model.md), [integration](integration-architecture.md) and [decisions](../adr/README.md).
