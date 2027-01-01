# Changelog

All notable changes to **FrameX** are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project aims to adhere to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- Community health documentation: `CODE_OF_CONDUCT.md`, `CONTRIBUTING.md`, `SUPPORT.md`, and GitHub issue/PR templates under `.github/`.
- GitHub Actions dependency review workflow (`.github/workflows/dependency-review.yml`) and expanded Dependabot coverage for `composer` and `npm`.
- Regression security tests (`tests/Feature/Security/OpenSourceSecurityAuditTest.php`).
- Content Type management (`/{current_team}/content/types`), Content Studio preview view (`/{current_team}/content/{content:slug}`), and modernized Workspace Activity Center with filtering and sanitized metadata drawer.
- Interactive Demo Billing Mode (`BILLING_MOCK=true`) for previewing subscription flows without live Stripe credentials.

### Fixed
- Scoped `MediaFolder` lookups and validation rules (`folder_id`, `parent_id`) strictly to the active team in `MediaController` to close cross-tenant IDOR paths.
- Added safe MIME allowlist validation to `MediaController::store()` to block dangerous executable and active content uploads.
- Added rate limiting (`throttle:30,1`) to the public form submission route (`POST /forms/{slug}/submit`).
- Restricted webhook endpoint URLs and form redirect URLs to `http` and `https` schemes (`url:http,https`).
- Fixed `.github/workflows/lint.yml` to use existing Vite+ scripts (`npm run check`, `npm run types:check`), `composer lint:check`, `npm ci`, and least-privilege `contents: read` permissions.
- Added `beta` branch coverage and a PHP compatibility matrix to `.github/workflows/tests.yml`.
- Fixed duplicate Command Menu mounting and relative avatar URL resolution in `UserInfo` and `AppHeader`.
- Fixed RichTextEditor sticky toolbar, placeholder repetition, SSR hydration guard, infinite `BubbleMenu` transaction loop, and added an interactive 8x8 Table Grid Picker with full row/column/cell management.

### Security
- Hardened webhook delivery failure handling and redacted sensitive metadata keys in Workspace Activity Center.
- Verified `framex:doctor` avoids exposing database exception details in output.
