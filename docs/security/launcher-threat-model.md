# Launcher threat model

|Threat|Control and residual boundary|
|---|---|
|Open redirect or credential injection|Reject extra payload and query parameters. Resolve by solution and current version. Require exact Destination product match and the single isolated HTTPS fixture. Canonical paths restrict segments to letters, digits, hyphen and underscore. No userinfo, ports, ambiguous separators, encoding, dot segments, queries or fragments.|
|Stale approval or self-review|Separate role permissions, fresh password and TOTP, actor separation, immutable proposal bytes, digest comparison, keyed approval seal and explicit pointer. Protect the database, key, staff identities and evidence separately.|
|Concurrent revocation|Lock member then solution then pointer and version. The approval writer locks its actor and solution first. Recheck at the write boundary. A decision already committed cannot be recalled.|
|Forged action or cross-member access|Web CSRF, scoped records, active grant ownership, account budget, verified email, MFA, suspension and deletion controls. No user-selected owner.|
|Hidden catalogue leakage|Published-only queries, generic removal and escaped Blade text. No external editorial or pricing shortcut on Hub detail.|
|Audit loss|Require event and security audit writes before redirect. Abort on storage failure. No personal clearing of registry or identity audit.|
|Credential or usage surveillance|No server fetch, proxy, external authentication, credential transfer, tracking, usage inference or raw client data in launch rows. Private responses, no-referrer and noindex.|
|Provider changes after navigation|Only the initial redirect is controlled. Recheck provider authority and downstream behaviour before any future activation. A malicious provider or later redirect remains outside platform control.|

Production and ordinary development CSP retain form-action self. Only isolated test Hub responses with the synthetic gate include the fixture path because some browsers apply form-action to the redirect. Tests terminate HTTPS on loopback. The fixture cannot forward requests. Outside testing the resolver always denies launches.

## Additional findings from review

- A trusted-looking altered label could mislead selection even with redirect checks intact. Verify both actor-bound digests and sealed content before returning options, results or actions. Corruption yields unknown fields. Compromise of the signing key and evidence store together remains a risk.
- Counting restricted outcomes alone lost attribution after personal clearing. Minimal ID snapshots preserve the association. Those IDs remain linkable personal information. Limit database and backup access, require a separately authorised investigation workflow and avoid analytics reuse. No retention schedule has been approved.
