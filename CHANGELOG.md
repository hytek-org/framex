# Changelog

All notable changes to **FrameX** are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project aims to adhere to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.2.1] - 2027-01-02

### Added
- Community health documentation and contribution support: `CODE_OF_CONDUCT.md`, `CONTRIBUTING.md`, `SUPPORT.md`, and GitHub issue and pull request templates.
- Dependency review and Composer security audit workflows, plus weekly Dependabot updates for Composer and npm.
- Security regression coverage for media access, URL validation, and sensitive diagnostic output.

### Changed
- Updated Composer and npm dependencies, including Vite+, `@vitejs/plugin-react`, Laravel Echo, and related tooling.
- Expanded CI checks for linting, static analysis, TypeScript, dependency audits, and tests across PHP 8.3, 8.4, and 8.5 on `main` and `beta`.
- Updated README setup guidance, project requirements, capability descriptions, security policy, and testing guidance.
- Raised the `framex:doctor` minimum PHP requirement to 8.3.

### Fixed
- Webhook dispatch now records delivery failures and rethrows network and HTTP 5xx errors so queues can retry them.
- Updated activity search query typing to support both Eloquent and base query builders.

### Security
- Restricted media folder lookups and folder references to the active team, and limited uploads to an explicit safe file-type allowlist.
- Limited webhook endpoints and form redirects to HTTP and HTTPS URLs.
- Sanitized database connection errors in `framex:doctor` and webhook delivery records.
- Rate-limited public form submissions to 30 requests per minute.

### Removed
- Removed obsolete GitHub skill documentation for Cashier and Echo.
