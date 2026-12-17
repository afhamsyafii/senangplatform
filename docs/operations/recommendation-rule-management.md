# Private development procedure

Use an isolated synthetic test database, an authorised synthetic operator and a private interactive terminal. No scheduled commands, production invocation, real staff or real mappings. The command accepts local or testing environments. Mapping changes require testing. Credentials are hidden prompts, never arguments. The operation prompts for JSON before authentication except for inspection. Use no sensitive data in JSON.

Run `php artisan recommendations:manage inspect ACTOR_ID` to check the active ID, versions, operator evidence and mapping revisions. Check the target, latest revision, owner authority and [permissions](../security/roles-permissions-matrix.md) before every change. Use a fresh TOTP for each operation.

|Action in php artisan recommendations:manage ACTION ACTOR_ID|Illustrative fixture input|
|---|---|
|map| `{"solution":1,"revision":0,"interests":["training"],"industries":["education"],"featured":true,"order":10}` |
|retire| `{"solution":1,"revision":1}` |
|propose| `{"interest":5,"industry":3,"featured":1,"reason":"Fixture review 6"}` |
|activate| `{"current":1,"version":2}` |

Replace example IDs with inspected fixture IDs. Map replaces the entire tag set. Use revision zero only on first assignment. Submit the returned revision on subsequent changes. Inspect again if another edit won. A distinct authorised reviewer must inspect the proposal and expected current version before activation. Verify state, stored actor, UTC timestamps, member reasons, fallback, absence of destination changes and the restricted event afterwards. Denials require investigation, never a direct database override.

For an incorrect mapping retire it or append a corrected reviewed revision. For rule recovery propose a fresh approved version and activate it after independent verification. Preserve historical evidence. Escalate broken state, unexpected actor details or suspected compromise. No fallback to an older rule, bypass or automatic repair. Down migration destroys Phase 06 controls and history. Rehearse only on disposable targets. Real operation requires new authority, backup and recovery verification, protected operator provisioning and a reviewed activation mechanism.
