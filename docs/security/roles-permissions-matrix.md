# Operator permission matrix

|Role|Private identity.assign|Private identity.suspend and reactivate|Legacy web admin|
|---|---|---|---|
|Member|Deny|Deny|Deny|
|Content editor|Deny|Deny|Deny|
|Application manager|Deny|Deny|Deny|
|Support agent|Deny|Deny|Deny|
|Security administrator|Deny|Ordinary members only|Deny|
|Super administrator|Other verified, active MFA identities only|Other accounts subject to last-super protection|Deny|

The role enum denies unknown permissions. Every non-member must be active, verified and enrolled. Require fresh password and TOTP from the operator. Identity control and user locks serialise changes. A separate one-time bootstrap is the only exception to the ban on self-assignment. Revoke target grants on each transition. Reactivation restores no old grant. No CMS, user search, exports, destination approvals or resource permissions are granted.
