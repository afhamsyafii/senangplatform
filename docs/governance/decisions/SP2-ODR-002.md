# SP2-ODR-002 · Central authentication and identity

Approved by repository owner in the implementation conversation (“OWNER APPROVAL — SP2-ODR-002”). Phase 02 and 02A accepted, including redesign, catalogue and refinements. Confirmed manual merge a3d04c1a590585f9d795bd84fafc4d786b542d0d. Development implementation and draft PR on feature/phase-03-central-authentication authorised. Stop for independent technical review and explicit owner acceptance.

1. Minimum password length 15 characters.
2. Support at least 64 characters without silent truncation.
3. Verified email mandatory for protected membership.
4. Member TOTP optional.
5. Privileged staff TOTP mandatory.
6. Secure single-use password reset expires after 60 minutes.
7. Member idle timeout 120 minutes.
8. Privileged staff idle timeout 30 minutes.
9. Recent reauthentication for sensitive operations.
10. Request-based deletion subject to future approved retention and deletion policy.
11. Persistent remember-me disabled.
12. Public registration disabled by default until separately authorised.
13. Legacy administration locked pending resource authorisation and security verification.
14. No automatic real privileged provisioning.

Approved controls include session revocation on sensitive changes, verification before email replacement, encrypted TOTP secrets, securely stored single-use recovery codes, private controlled CLI bootstrap, preservation of legitimate identities and data, prevention of elevation and unauthorised administration, and redacted security auditing.

No production registration, legacy admin activation, real staff provisioning, production account or session changes, tracking, unapproved external destinations, external SSO, deployment, Phase 04 or automatic merging. Legal policy, retention, live email and hosting compatibility require separate decisions. SP2-ODR-001 and SRS v0.1 remain intact.
