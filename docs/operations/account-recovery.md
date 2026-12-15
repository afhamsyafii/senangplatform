# Account recovery

Use the generic forgot-password form. The repository creates a hashed one-use token valid for 60 minutes. Request a fresh link after a credential transition. A successful reset revokes sessions, clears pending email and persistent credentials, and sends a security notice. It never completes an MFA challenge. Existing staff and members must provide their factor on the next login.

With a lost device, use a previously saved recovery code once. A fresh TOTP and password are still necessary to change factors. Without a working authenticator, open a private recovery case. Record only case ID, actor, target, decision and time. Verify identity independently, require a second authorised reviewer and suspend through another eligible administrator if safe. Never ask for passwords, OTPs, recovery codes or a key screenshot.

There is no automated factor override. Escalate lost staff authenticators and the sole-super case to the owner for a separately approved, witnessed revocation and re-enrolment procedure. Require investigation, new proof, credential rotation, audit reconciliation and user notification before restoring privileges. Never re-run bootstrap or bypass MFA.

Deletion requests remain pending until cancelled or resolved under a future approved policy. Review legal holds, relationships, backup expiry, audit preservation and anonymisation before implementing any final erasure. No retention interval has been approved.
