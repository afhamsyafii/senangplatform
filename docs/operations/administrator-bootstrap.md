# Private administrator bootstrap

No real operator is authorised. The only supported exercise is an explicitly selected synthetic account in an isolated development environment. Use a private terminal with restricted OS access and no input capture. Verify the target ID independently against the written approval. Confirm the database is disposable, email is verified and TOTP enrolment was completed by the account holder.

The command shape is `php artisan identity:manage bootstrap ACTOR_ID TARGET_ID`. For bootstrap the IDs must match. The interactive confirmation identifies the target and privilege. Enter the account password and a fresh authenticator code at hidden prompts. Never supply either through command arguments, shared credentials, environment overrides or tickets. Noninteractive, non-terminal and non-development invocation are refused.

The singleton lock and first-use timestamp prevent concurrent or repeated creation. Check one successful operator.bootstrap.super-admin event, revoked sessions and unchanged legacy denial. Stop on ambiguity. Do not clear the singleton or grant access with a SQL update.

Later synthetic operations use `identity:manage assign ACTOR_ID TARGET_ID --role=ROLE`, or suspend or reactivate with the two IDs. Follow the [permission matrix](../security/roles-permissions-matrix.md). Review event actor and target independently. Privileged console access and real staffing require separate owner and security approval.
