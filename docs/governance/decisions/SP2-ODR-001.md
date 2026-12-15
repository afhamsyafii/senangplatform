# SP2-ODR-001 • Owner decisions for development

The following decisions were explicitly approved by the project owner on 15 December 2026.

Decision reference: SP2-ODR-001.

- APPROVED: SRS v0.1 as the authoritative development baseline.
- APPROVED: Senang Platform as the overall product and ecosystem brand.
- APPROVED: Senang Hub as the registered-user portal name.
- APPROVED: Senang ID as the working name for future centralised identity services.
- APPROVED: Laravel 13, PHP 8.4 and modular monolith architecture for development.
- APPROVED: Public registration remains disabled until Phase 03 authentication is completed and approved.
- APPROVED: Administrative access remains locked until secure privileged access is implemented.
- APPROVED: The existing production website remains operational and unchanged.
- APPROVED: External destinations require explicit verification and approval before enabling links.
- APPROVED: Visitor tracking remains disabled pending privacy approval.
- APPROVED: SSO remains disabled until external provider capabilities are verified.

DEPLOYMENT ISOLATION:

The project owner explicitly confirms that main cannot automatically deploy to production.

This confirmation permits the development integration branch to contain approved foundation and subsequent development code without updating the existing live website.

It does not authorise production deployment.

The separate owner approval record supersedes the original draft designation for governance purposes.

Do not rewrite the original specification merely to change its approval status.

The following remain unapproved or unverified:

- Individual application destinations.
- Official external login and registration URLs.
- External provider authentication capabilities.
- Permanent visual design assets and logo specifications.
- Final legal and privacy content.
- Data retention periods.
- Production hosting compatibility.
- Operational recovery targets.
- Live SMTP and CAPTCHA configuration.
- Production deployment.

Distinguish approved decisions from proposed implementation choices.

