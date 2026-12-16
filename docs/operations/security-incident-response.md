# Identity incident response

1. Open a restricted case with UTC time, event type, actor and target IDs and outcome. Look for bursts of login or challenge denials, repeated reset requests, recovery use, email changes, revoked grants or unexpected operator actions. Anonymous failures can lack an attributable actor. Do not copy request bodies, URLs, secrets, IP histories or session identifiers.
2. Preserve access-controlled evidence and compare the operator decision record. Escalate to the security owner. Obtain separate authorisation for any live changes. Contain affected accounts using the controlled suspension process where permitted. Preserve the last effective super administrator.
3. Investigate mailbox, app key, backups and terminal access. Treat suspected key loss as potential factor exposure. Plan reviewed secret rotation and re-enrolment. Preserve decryptability until a recovery plan is approved.
4. Confirm old grants and reset tokens fail, staff still require MFA and the legacy gate remains closed. Notify affected people via an approved channel. Record findings and closure under the approved incident process.

The application offers no user audit editor. Database administrators retain infrastructure access. Immutable export, alert routing, privacy notices, access reviews, retention, legal holds and breach reporting timelines require operational and legal decisions.

## Phase 03A · correlation

Group failed login and challenge events for known identities by target ID, controlled event, denied outcome and UTC window. A target is not proof of the caller's identity. Failed operator attempts carry claimed actor and target IDs where resolvable, including exhausted budgets. Unknown-address denials remain unattributed. No persistent email fingerprint was added to audit history. The separate keyed attempt buckets are private operational counters, never visitor analytics. See the [threat model](../security/authentication-threat-model.md) for rotation implications.

For identity request failures the application reporter retains exception type and omits message and SQL bindings. Notification failures use fixed text. Never export complete exceptions, URLs, form data, database sessions or challenge values. Filter signed query strings and token-bearing paths at proxy, access log and APM boundaries independently. Verify this on staging before allowing any live traffic. No public audit surface, automatic alerts or retention deletion were introduced.
