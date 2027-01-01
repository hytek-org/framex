# Contributing to FrameX

Thank you for your interest in contributing to **FrameX**. This guide explains how to set up a local development environment, run quality checks, and submit pull requests.

## Architecture Overview

FrameX is a modular Laravel 13, React 19, TypeScript, and Inertia.js v3 starter platform:

- **Backend (`app/`)**: Laravel 13 application with core modules under `app/FrameX/Modules/` (`ContentStudio`, `Forms`, `Webhooks`, `Analytics`), blueprints under `app/FrameX/Blueprints/`, and interactive installation logic under `app/FrameX/Installation/`.
- **Frontend (`resources/js/`)**: React 19 pages and components using Inertia.js v3, TypeScript, Tailwind CSS v4, Radix UI / shadcn components, TipTap 3, and Laravel Wayfinder typed routes.
- **Public & Developer Docs (`resources/docs/`)**: Static Markdown documentation rendered by `DocumentationController` at `/docs`.
- **Tests (`tests/`)**: Pest 5 feature and unit tests.

## Prerequisites

- **PHP** 8.3+ (CI checks against PHP 8.3–8.5)
- **Composer** 2.x
- **Node.js** 20+ (CI uses Node.js 22) and **npm**
- **Database**: SQLite (default for local dev & tests), MySQL, or PostgreSQL

## Local Setup

1. Fork and clone the repository:

   ```bash
   git clone https://github.com/hytek-org/framex.git
   cd framex
   ```

2. Install dependencies and initialize the environment:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   touch database/database.sqlite
   php artisan migrate
   php artisan storage:link
   npm ci
   npm run build
   ```

   Alternatively, you can run `composer setup` or use the interactive installer `php artisan framex:install`.

3. Start the development environment:

   ```bash
   composer run dev
   ```

## Quality Checks & Testing

Before opening a pull request, run the relevant checks:

```bash
# Validate Composer manifest
composer validate --strict

# Run PHP formatting check (Laravel Pint)
composer lint:check
# Auto-fix PHP formatting
composer lint

# Run static analysis (Larastan / PHPStan, level 7)
composer types:check

# Run Pest test suite
php artisan test

# Run TypeScript type checking
npm run types:check

# Run frontend formatting / checks (Vite+)
npm run check
# Auto-fix frontend formatting
npm run check:fix

# Build production assets
npm run build
```

## Database & Migration Guidelines

- Never rewrite existing migrations that may already be applied in downstream installations; add new corrective migrations instead.
- Keep migrations reversible with accurate `down()` methods where feasible.
- Ensure queries remain compatible with SQLite, MySQL, and PostgreSQL.
- Always scope tenant queries by `team_id` and never trust user-supplied `team_id` values.

## Security & Multi-Tenancy Guidelines

- Do **not** report security vulnerabilities in public issues. See [SECURITY.md](SECURITY.md).
- Enforce server-side authorization and team membership (`EnsureTeamMembership`, policies, and scoped validation rules such as `Rule::exists(...)->where('team_id', $team->id)`).
- Validate external URLs strictly (e.g., `url:http,https`) and restrict uploaded file types on public disks.
- Never commit `.env` files, API tokens, private keys, or customer data.

## Branching & Pull Requests

1. Create a descriptive branch from the repository's active base branch (e.g., `fix/media-folder-scoping`, `feat/content-type-manager`, `docs/contributing-guide`).
2. Follow clear, concise commit messages (Conventional Commits style is encouraged, e.g., `feat:`, `fix:`, `docs:`, `test:`, `chore:`).
3. Include Pest regression tests for behavior changes and security fixes.
4. Keep pull requests focused and small; explain the problem, root cause, and verification commands executed.
5. Update relevant documentation under `resources/docs/` or `README.md` when behavior changes.

## Reporting Bugs & Requesting Features

- Use the [Bug Report](https://github.com/hytek-org/framex/issues/new?template=bug_report.yml) template for reproducible defects.
- Use the [Feature Request](https://github.com/hytek-org/framex/issues/new?template=feature_request.yml) template for enhancements.

## Code of Conduct

All participants are expected to follow our [Code of Conduct](CODE_OF_CONDUCT.md).
