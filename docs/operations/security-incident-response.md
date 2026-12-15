# Identity incident response

1. Open a restricted case with UTC time, event type, actor and target IDs and outcome. Look for bursts of login or challenge denials, repeated reset requests, recovery use, email changes, revoked grants or unexpected operator actions. Anonymous failures can lack an attributable actor. Do not copy request bodies, URLs, secrets, IP histories or session identifiers.
2. Preserve access-controlled evidence and compare the operator decision record. Escalate to the security owner. Obtain separate authorisation for any live changes. Contain affected accounts using the controlled suspension process where permitted. Preserve the last effective super administrator.
3. Investigate mailbox, app key, backups and terminal access. Treat suspected key loss as potential factor exposure. Plan reviewed secret rotation and re-enrolment. Preserve decryptability until a recovery plan is approved.
4. Confirm old grants and reset tokens fail, staff still require MFA and the legacy gate remains closed. Notify affected people via an approved channel. Record findings and closure under the approved incident process.

The application offers no user audit editor. Database administrators retain infrastructure access. Immutable export, alert routing, privacy notices, access reviews, retention, legal holds and breach reporting timelines require operational and legal decisions.
