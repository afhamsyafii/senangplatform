# Operator permission matrix

|Role|Private identity.assign|Private identity.suspend and reactivate|Legacy web admin|
|---|---|---|---|
|Member|Deny|Deny|Deny|
|Content editor|Deny|Deny|Deny|
|Application manager|Deny|Deny|Deny|
|Support agent|Deny|Deny|Deny|
|Security administrator|Deny|Ordinary members only|Deny|
|Super administrator|Other verified, active MFA identities only|Other accounts subject to last-super protection|Deny|

The role enum denies unknown permissions. Every non-member must be active, verified and enrolled. Require fresh password and TOTP from the operator. Identity control and user locks serialise changes. A separate one-time bootstrap is the only exception to the ban on self-assignment. Revoke target grants on each transition. Reactivation restores no old grant. No CMS, user search, exports or web administration permissions are granted.

## Phase 05 private registry permissions

Application managers and super administrators may propose. Security and super administrators may decide, activate or block versions. All three roles may inspect. No other role has access. No self-approval or self-activation. [Review controls](destination-approval.md) require interactive development access, current staff status, password and a fresh authenticator code.

## Phase 06 private recommendation permissions

|Explicit permission|Permitted roles|Purpose|
|---|---|---|
|recommendations.inspect|Application manager, security administrator, super administrator|Inspect proposal, mapping and activation history|
|recommendations.map|Application manager, super administrator|Replace, order, feature or retire synthetic mappings in isolated testing|
|recommendations.propose|Application manager, super administrator|Submit a bounded rule proposal with change reference|
|recommendations.activate|Security administrator, super administrator|Verify and activate an existing pending version under a separate identity|

No default member, editor or support access. Staff require current eligibility, password and unused TOTP under an account lock with attempt limiting. The console requires a private interactive terminal. Roles do not confer public controller access, production authority or destination rights. [Operator procedure](../operations/recommendation-rule-management.md).
