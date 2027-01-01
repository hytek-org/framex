# Security Policy

## Supported Versions

Security fixes are maintained for the active release branch of FrameX.

| Version | Supported |
| ------- | --------- |
| `1.2.1` (latest minor release) | :white_check_mark: |
| Older unsupported releases | :x: |

## Reporting a Vulnerability

If you discover a security vulnerability in FrameX, please **do not** create a public GitHub issue, pull request, or discussion post.

Report it privately using one of the following methods:

- **Email:** Send details to `support@hytek.org.in`.
- **GitHub Security Advisories:** Use the **Report a vulnerability** button under the repository's **Security** tab at [hytek-org/framex](https://github.com/hytek-org/framex/security/advisories).

## What to Include

To help maintainers triage and reproduce the issue efficiently, please include:

- A clear description of the vulnerability and its potential impact.
- Affected files, routes, endpoints, or modules.
- Step-by-step reproduction instructions or a minimal proof of concept.
- Environment details (PHP version, database driver, relevant configuration flags without real secrets).

## Handling Process

After receiving a report, maintainers will review and validate the issue privately, work on a fix when confirmed, and coordinate responsible disclosure with the reporter before publishing details publicly.

## Security-Sensitive Areas in FrameX

When reviewing or contributing code, pay particular attention to:

- Multi-tenant workspace isolation (`EnsureTeamMembership`, `team_id` scoping on queries and validation rules).
- Authentication, 2FA, passkeys, and session management (Laravel Fortify & account center).
- Team-scoped Sanctum API tokens (`TeamScopedApiTokenMiddleware`).
- File uploads and storage access (`DriveController`, `MediaController`).
- Outbound webhooks (`WebhookController`, `DispatchWebhookJob` HMAC signing and URL validation).
- Public form submissions and exports (`FormSubmissionController`, `FormManagementController`).
