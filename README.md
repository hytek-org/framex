<p align="center">
  <img
    src="https://repository-images.githubusercontent.com/983232819/23c0e5c7-eb16-44f7-b269-d1e771cabace"
    alt="FrameX — a modular workspace foundation for Laravel products"
    width="100%"
  />
</p>

<p align="center">
  <a href="https://github.com/hytek-org/framex/actions/workflows/tests.yml"><img src="https://github.com/hytek-org/framex/actions/workflows/tests.yml/badge.svg" alt="Tests" /></a>
  <a href="https://github.com/hytek-org/framex/actions/workflows/lint.yml"><img src="https://github.com/hytek-org/framex/actions/workflows/lint.yml/badge.svg" alt="Lint" /></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-blue.svg" alt="MIT License" /></a>
</p>

<p align="center">
  <a href="#installation">Get started</a> ·
  <a href="#capabilities">Capabilities</a> ·
  <a href="#architecture">Architecture</a> ·
  <a href="#documentation">Documentation</a>
</p>

## Overview

**FrameX** is an open-source, modular application foundation by **HYTEK** for teams building multi-tenant products with Laravel and React. It brings workspace management, team permissions, identity, content, forms, webhooks, subscriptions, API access, and real-time infrastructure into one codebase.

Use it as a starting point for SaaS products, internal platforms, and content-driven applications—then extend the modules and workflows around your product instead of assembling every foundation service from scratch.

## Capabilities

- **Workspaces and team access** — Multi-tenant teams, member invitations, team switching, member management, role-based permissions, and team-scoped authorization.
- **Identity and account security** — Laravel Fortify authentication, TOTP two-factor authentication, passkeys, active session management, and account audit logs.
- **Content Studio and publishing** — TipTap 3 editor with sticky toolbar, selection formatting, highlighting, and table tools; content types, revision history and diffs, SEO metadata, categories, tags, media library, and public blog rendering.
- **Forms and webhooks** — Dynamic form builder, rate-limited public submissions, CSV exports, and outbound HMAC-SHA256-signed webhooks with delivery logs and queue retries.
- **Billing and subscriptions** — Laravel Cashier with Stripe, plan upgrades, scheduled downgrades, and invoices. `BILLING_MOCK=true` enables Demo Billing Mode for previews without Stripe credentials.
- **API and real-time services** — Team-scoped Laravel Sanctum tokens with activity logging, plus Laravel Reverb WebSockets.
- **Developer tooling** — Interactive installer, environment diagnostics, module management, solution blueprints, demo seeding, and module scaffolding.

## Architecture

FrameX keeps product domains and platform concerns organized under `app/FrameX/`. The current application structure includes:

```text
app/FrameX/
├── Core/             # Shared platform services and registries
├── Modules/          # Product capabilities
│   ├── ContentStudio/
│   ├── Forms/
│   ├── Webhooks/
│   └── Analytics/
├── Blueprints/       # Reusable solution blueprints
└── Installation/     # Environment and setup workflow
```

The frontend lives in `resources/js/`, with React, TypeScript, Inertia.js, and Laravel Wayfinder. Static in-app documentation is maintained in `resources/docs/` and served by the application at `/docs`.

### Extending the platform

- **Modules** keep application capabilities grouped by domain. Inspect, enable, and disable modules with the FrameX Artisan commands.
- **Custom modules** can be scaffolded with `php artisan framex:make-module`.
- **Solution blueprints** provide reusable starting configurations that can be listed and installed through Artisan.
- **Workspace scoping** keeps team membership, authorization, and team-scoped API access aligned with the active team context.

## Technology stack

| Area | Technologies |
| --- | --- |
| **Backend** | PHP 8.3+, Laravel 13 (`^13.50`), Laravel Fortify, Sanctum, Cashier, Reverb, Wayfinder |
| **Frontend** | React 19 (`^19.2`), Inertia.js v3, TypeScript, Tailwind CSS v4, Radix UI, TipTap 3, Recharts, Lucide React |
| **Identity and access** | Fortify, TOTP 2FA, Laravel Passkeys integration, team RBAC, Sanctum API tokens |
| **Billing and real-time** | Stripe through Cashier, Laravel Reverb, queued webhook delivery and retries |
| **Testing and quality** | Pest 5, Larastan / PHPStan, Laravel Pint, Vite+ (`vp`), TypeScript (`tsc`) |

## Installation

### Requirements

- PHP **8.3 or later**
- Composer **2.x**
- Node.js **20 or later** and npm (CI currently uses Node.js 22)
- SQLite, MySQL, or PostgreSQL

### Recommended: Laravel installer

Create a new application from the FrameX starter:

```bash
laravel new my-app --using=hytek/framex
```

The project setup hook launches `php artisan framex:install`. The interactive wizard helps configure the application environment, database connection, application key, migrations, storage link, optional modules, authentication features, and frontend dependencies.

For scripted or CI environments, run the installer without prompts:

```bash
php artisan framex:install --no-interaction
```

### Manual installation

```bash
git clone https://github.com/hytek-org/framex.git my-app
cd my-app
composer install
cp .env.example .env
php artisan key:generate

# Create the SQLite database file when using SQLite.
touch database/database.sqlite

php artisan migrate
php artisan storage:link
npm ci
npm run build
```

For MySQL or PostgreSQL, configure the database connection in `.env` instead of creating the SQLite file. Then run the migrations and continue with the remaining setup steps.

Start the local development environment:

```bash
composer run dev
```

## Developer workflow

### Artisan commands

| Command | Purpose |
| --- | --- |
| `php artisan framex:install` | Configure a new or existing FrameX installation. |
| `php artisan framex:doctor` | Diagnose the environment, database, storage, modules, and blueprints. |
| `php artisan framex:modules:list` | List available FrameX modules. |
| `php artisan framex:module:enable` / `framex:module:disable` | Enable or disable a module. |
| `php artisan framex:make-module` | Scaffold a module. |
| `php artisan framex:blueprint:list` | List available solution blueprints. |
| `php artisan framex:blueprint:install` | Install a solution blueprint. |
| `php artisan framex:demo:seed` | Seed demo workspace data. |
| `php artisan framex:token` | Generate a team-scoped personal access token with scopes. |
| `php artisan content:publish-scheduled` | Publish scheduled Content Studio items. |
| `php artisan test` | Run the Pest test suite. |

### Composer scripts

```bash
composer run dev          # Start the local development processes
composer validate --strict # Validate composer.json
composer lint:check       # Check PHP formatting with Pint
composer lint             # Apply PHP formatting with Pint
composer types:check      # Run Larastan / PHPStan
composer test             # Run PHP formatting, static analysis, and tests
```

### Frontend scripts

```bash
npm run check       # Run Vite+ checks
npm run check:fix   # Apply supported Vite+ fixes
npm run types:check # Check TypeScript types
npm run build       # Build production assets
npm run build:ssr   # Build production assets with SSR
```

### Continuous integration

GitHub Actions runs the backend test workflow across PHP 8.3, 8.4, and 8.5, with Node.js 22 for frontend installation and builds. The quality workflow validates Composer, checks Pint formatting, runs Larastan, and checks frontend and TypeScript quality.

## Documentation

The in-app documentation is written as Markdown in [`resources/docs/`](resources/docs/) and is available at **`/docs`** when a FrameX application is running.

For project setup and contribution guidance, see [`CONTRIBUTING.md`](CONTRIBUTING.md).

## Community and support

- [Contributing guidelines](CONTRIBUTING.md)
- [Code of Conduct](CODE_OF_CONDUCT.md)
- [Support](SUPPORT.md)
- [Changelog](CHANGELOG.md)
- [Security policy](SECURITY.md) — please report vulnerabilities privately.

## License

FrameX is open-source software licensed under the [MIT License](LICENSE).

Copyright (c) 2026 **HYTEK**.
