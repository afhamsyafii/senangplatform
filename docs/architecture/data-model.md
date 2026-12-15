# Data model

No Phase 01 schema change. Existing users, password_reset_tokens, sessions, cache, cache_locks, jobs, job_batches and failed_jobs are sufficient. Legacy solutions own solution_features, pricing_plans and solution_videos by solution_id. video_categories group videos. menus own hierarchical menu_items with optional pages. Preserve company_details, contacts and visits. Inventory live references and reconcile historical migration order before any import. Do not infer registry approval from solutions.solution_url.

## Planned relations only

Use plural snake_case tables, unsigned bigint id, UTF-8 (utf8mb4), UTC created_at/updated_at, local presentation Asia/Kuala_Lumpur. Required by default. Declare nullable fields and explicit FK deletion rules. Parent deletes restrict by default. Cascade disposable pivots only. Pseudonymise retained events under approved policy. Index FKs, status plus publication time and event owner plus time. Validate and constrain in DB. Wrap dependent writes and audit records in one transaction, lock competing approvals, dispatch after commit.

|Area|Keys and relationships|
|---|---|
|Identity|Unique normalised users email after collision review. user_profiles unique user_id. roles, permissions unique codes. user_roles and role_permissions unique FK pairs. legal_acceptances unique user, document and version. Revoke sessions and reset tokens on security changes.|
|Registry|categories 1:N applications with unique slug. application_versions unique application and version. Separate author and approver. application_tags unique key with application_tag_links unique pair. Restrict deletion of referenced versions.|
|Workspace|user_applications unique user/application with favourite state. launch_events reference actor and approved version, outcome and time. recommendation_rules versioned. recommendation_dismissals unique user/application.|
|Content|Reuse pages after reconciliation. media private by default. announcements with announcement_recipients unique announcement/user and nullable read_at.|
|Governance|tickets belong to a user, ticket_messages to ticket and author. audit_events immutable with actor, target and outcome. system_settings unique key without secrets.|
|Later|organisations and organisation_memberships unique organisation/user. integrations belong to applications. external_identities unique issuer/subject with verified user FK, never an email join.|

Phase 01A corrected historical bodies without changing the final schema. See [compatibility](../operations/database-compatibility.md). Do not run generic rollback on populated systems.
