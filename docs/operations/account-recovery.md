# Account recovery

Use the generic forgot-password form. The repository creates a hashed one-use token valid for 60 minutes. Request a fresh link after a credential transition. A successful reset revokes sessions, clears pending email and persistent credentials, and sends a security notice. It never completes an MFA challenge. Existing staff and members must provide their factor on the next login.

With a lost device, use a previously saved recovery code once. A fresh TOTP and password are still necessary to change factors. Without a working authenticator, open a private recovery case. Record only case ID, actor, target, decision and time. Verify identity independently, require a second authorised reviewer and suspend through another eligible administrator if safe. Never ask for passwords, OTPs, recovery codes or a key screenshot.

There is no automated factor override. Escalate lost staff authenticators and the sole-super case to the owner for a separately approved, witnessed revocation and re-enrolment procedure. Require investigation, new proof, credential rotation, audit reconciliation and user notification before restoring privileges. Never re-run bootstrap or bypass MFA.

Deletion requests remain pending until cancelled or resolved under a future approved policy. Review legal holds, relationships, backup expiry, audit preservation and anonymisation before implementing any final erasure. No retention interval has been approved.

## Phase 03A · recovery decisions

|Scenario|Current boundary|
|---|---|
|Forgotten password with authenticator|Reset revokes existing grants. Sign in again and supply TOTP.|
|Forgotten password with a valid recovery code|After reset, supply the new password and redeem the code once.|
|Lost device with a valid code|Login is possible. The account notice explains why fresh TOTP is still needed to replace codes or change the device.|
|Lost device without codes|No self-service recovery. Refer to restricted review.|
|Suspension|Generic response. No reset issuance or redemption. Reactivation restores no prior grants.|
|Staff|No email-only fallback or operator access with a recovery code. Preserve mandatory MFA.|
|Sole effective super administrator|Escalate to owner and independent security reviewer. No automatic recovery or second bootstrap.|

Proposed procedure only, pending approval. Verify identity using independently established evidence and a trusted contact channel. Require documented owner and independent reviewer decisions. Preserve relevant audit evidence. Plan revocation of all grants, tokens and previous factors under dual control. Require witnessed new enrolment and fresh authentication, issue replacement recovery codes privately and independently check role scope. Record redacted outcomes and notify the established address and security team via approved channels. A support case grants no right to perform these steps.
