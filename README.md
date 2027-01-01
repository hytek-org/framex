# FrameX — Enterprise Laravel 13 & React Workspace Platform

[![Tests](https://github.com/hytek-org/framex/actions/workflows/tests.yml/badge.svg)](https://github.com/hytek-org/framex/actions/workflows/tests.yml)
[![Lint](https://github.com/hytek-org/framex/actions/workflows/lint.yml/badge.svg)](https://github.com/hytek-org/framex/actions/workflows/lint.yml)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

FrameX is an open-source, modular **Laravel 13**, **React 19**, **TypeScript**, and **Inertia.js v3** starter platform built by **HYTEK**. It provides multi-tenant team workspaces, enterprise authentication, content management, dynamic forms, outbound webhooks, subscription billing, and real-time WebSocket infrastructure out of the box.

## Key Capabilities

- **Workspaces & Team RBAC**: Multi-tenant teams, role-based permissions, email invitations, team switching, and member management (`EnsureTeamMembership`, `TeamPolicy`).
- **Enterprise Identity & Security**: Laravel Fortify authentication, TOTP two-factor authentication (2FA), passkeys, active session management, and account audit logs.
- **Content Studio, Blog & Media**: TipTap 3 rich-text editor (sticky toolbar, floating selection formatting & highlighting, interactive table grid picker & management), content types, revision history with diffs, SEO metadata, categories/tags, media library, and public blog rendering.
- **Forms & Webhooks**: Dynamic form builder with rate-limited public submission endpoints, CSV exports, and HMAC-SHA256 signed outbound webhooks with delivery logs and queue retries.
- **Billing & Subscriptions**: Laravel Cashier Stripe integration with plan upgrades, scheduled downgrades, invoices, and a built-in **Demo Billing Mode** (`BILLING_MOCK=true`) for previews without exposing Stripe keys.
- **API & Real-Time Infrastructure**: Team-scoped Sanctum API tokens with activity logging, plus Laravel Reverb WebSockets.
- **Developer Tooling**: Interactive CLI installer (`php artisan framex:install`), environment diagnostics (`php artisan framex:doctor`), solution blueprints, and modular architecture under `app/FrameX/`.

## Technology Stack

| Layer | Technology |
| --- | --- |
| **Backend** | PHP 8.3+, Laravel 13, Laravel Fortify, Laravel Sanctum, Laravel Cashier, Laravel Reverb, Laravel Wayfinder |
| **Frontend** | React 19, Inertia.js v3, TypeScript, Tailwind CSS v4, Radix UI, TipTap 3, Recharts, Lucide React |
| **Quality & Testing** | Pest 5, Larastan (PHPStan level 7), Laravel Pint, Vite+ (`vp`), TypeScript (`tsc`) |

## Requirements

- PHP **8.3+**
- Composer **2.x**
- Node.js **20+** (CI uses Node.js 22) & npm
- SQLite, MySQL, or PostgreSQL

## Installation

### Interactive Installer (Recommended)

```bash
laravel new my-app --using=hytek/framex
```

The interactive `php artisan framex:install` wizard configures your `.env`, database connection (SQLite, MySQL, or PostgreSQL), application key, migrations, storage link, optional modules, and frontend dependencies.

For CI/CD or non-interactive setups:

```bash
php artisan framex:install --no-interaction
```

### Manual Installation

```bash
git clone https://github.com/hytek-org/framex.git my-app
cd my-app
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan storage:link
npm ci
npm run build
```

## Available Commands

### Artisan Commands

- `php artisan framex:install` — Run the interactive FrameX setup wizard.
- `php artisan framex:doctor` — Run environment, database, storage, module, and blueprint diagnostics.
- `php artisan framex:modules:list` / `framex:module:enable` / `framex:module:disable` — Inspect and manage FrameX modules.
- `php artisan framex:make-module` — Scaffold a new FrameX module.
- `php artisan framex:blueprint:list` / `framex:blueprint:install` — List and install solution blueprints.
- `php artisan framex:demo:seed` — Seed demo workspace data.
- `php artisan framex:token` — Generate a team-scoped personal access token with scopes.
- `php artisan content:publish-scheduled` — Publish scheduled Content Studio items.
- `php artisan test` — Run the Pest test suite.

### Composer & npm Scripts

```bash
# Start local development servers
composer run dev

# Validate Composer manifest
composer validate --strict

# PHP formatting (Laravel Pint)
composer lint:check
composer lint

# PHP static analysis (Larastan / PHPStan)
composer types:check

# Frontend checks & build (Vite+)
npm run types:check
npm run check
npm run check:fix
npm run build
npm run build:ssr
```

## Documentation

- In-app static Markdown documentation lives in `resources/docs/` and is served at `/docs`.

## Community & Support

- **Contributing**: See [CONTRIBUTING.md](CONTRIBUTING.md) for local setup, coding standards, and pull request guidelines.
- **Code of Conduct**: See [CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md).
- **Support**: See [SUPPORT.md](SUPPORT.md).
- **Changelog**: See [CHANGELOG.md](CHANGELOG.md).
- **Security**: Please report vulnerabilities privately following [SECURITY.md](SECURITY.md).

## License

FrameX is open-sourced software licensed under the [MIT License](LICENSE) — Copyright (c) 2026 **HYTEK**.
