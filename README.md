# National Pest Surveillance System (NPSS)

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-9.4.1-FF2D20?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=flat-square&logo=php)
![Livewire](https://img.shields.io/badge/Livewire-2.12-FB70A9?style=flat-square)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?style=flat-square&logo=tailwindcss)
![Pest](https://img.shields.io/badge/Tested_with-Pest-4ADE80?style=flat-square)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

**Enterprise Rice Pest Surveillance & Public Health Intelligence Platform**  
Developed for the **Department of Agriculture — National Plant Protection Service (Sri Lanka)**

[Overview](#overview) • [Core Capabilities](#core-capabilities) • [Tech Stack](#tech-stack) • [Quick Start](#quick-start) • [Testing & QA](#testing--qa) • [Documentation](#documentation)

</div>

---

## Overview

The **National Pest Surveillance System (NPSS)** digitalizes weekly paddy pest surveillance across Sri Lanka's agricultural hierarchy (**Region → Province → District → Agrarian Service Center → AI Range**). Field collectors submit 10-location weekly observations for key rice pests (*Thrips, Gall Midge, Leaffolder, Yellow Stem Borer, BPH+WBPH, Paddy Bug*). The platform automatically calculates standardized Department of Agriculture risk codes (`0, 1, 3, 5, 7, 9`), dispatches in-app high-risk outbreak alerts (`7` and `9`), generates provincial PDF memos and Excel datasets, and provides role-specific analytics dashboards.

---

## Core Capabilities

- **5-Role RBAC Architecture**: Dedicated workflows and dashboards for `admin`, `collector`, `deputyDirector`, `pda`, and `extensionAndTrainingDirector`, enforced via middleware, Laravel Policies (`CollectorPolicy`, `CommonDataCollectPolicy`, `PestPolicy`), and Livewire permission checks.
- **Authoritative Surveillance Domain Services**:
  - `PestRiskCalculator`: Single source of truth for all pest risk thresholds and multi-collector aggregations.
  - `RiceSeasonService`: Automatic Sri Lanka Yala (Mar–Sep) and Maha (Oct–Feb, leap-year aware) season resolution.
  - `PestDataService`: Transactional weekly record persistence with automatic critical outbreak alerts (`7` and `9`).
  - `CollectorDirectoryService`: Unified collector directory PDF formatting across director dashboards.
- **Interactive Analytics & Mapping**: Standardized LarapexCharts (ApexCharts), Chart.js multi-season/weather/variety comparison charts with live light/dark synchronization, and Leaflet interactive collector maps.
- **Automated Reports & Exports**: Provincial 2-week PDF pest memos (DomPDF), Sinhala-capable other-info reports, collector registries, date-ranged Excel exports (Maatwebsite Excel), and scheduled Friday surveillance checks (`RunEveryFriday`).
- **Enterprise Security**: Optional/forced TOTP Two-Factor Authentication, constant-time invite token onboarding, Sanctum token-scoped REST API with rate limiting and API Resources, CSRF-protected logout, audit trails, and Linux case-sensitivity compliance.

---

## Tech Stack

| Layer | Technologies |
|-------|-------------|
| **Backend** | Laravel `9.4.1`, PHP `8.0+`, Livewire `2.12`, Laravel Sanctum `2.14` |
| **Frontend** | Blade, Tailwind CSS `3.4`, Alpine.js `3`, Vite `4`, Chart.js `4`, LarapexCharts `8`, Leaflet `1.9` |
| **Reporting & Integrations** | DomPDF `3.1`, Maatwebsite Excel `3.1`, RobThree TwoFactorAuth `1.8`, Google Gemini PHP `2.0` |
| **Database** | MySQL (production), SQLite `:memory:` (automated tests) |
| **Quality & Testing** | Pest PHP, PHPUnit, Larastan (PHPStan), Laravel Pint |

---

## Quick Start

```bash
# 1. Install PHP & JS dependencies
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Run migrations (use additive migrate only; never run migrate:fresh on production)
php artisan migrate

# 4. Build frontend assets
npm run build

# 5. Start local server
php artisan serve
```

For full setup, Docker deployment, and Linux production instructions, see [docs/development/DEVELOPMENT_GUIDE.md](docs/development/DEVELOPMENT_GUIDE.md).

---

## Testing & QA

```bash
# Run full Pest test suite (runs against isolated SQLite :memory:)
./vendor/bin/pest --no-coverage

# Static analysis (Larastan / PHPStan)
./vendor/bin/phpstan analyse app

# Code formatting check (Laravel Pint)
./vendor/bin/pint --test

# Production frontend bundle check
npm run build
```

---

## Documentation

Complete, codebase-grounded engineering documentation lives in [`docs/`](docs/):

- [System Architecture](docs/architecture/SYSTEM_ARCHITECTURE.md) — Layers, RBAC roles, surveillance workflows, security model
- [Project Structure](docs/architecture/PROJECT_STRUCTURE.md) — Directory map and Linux-safe legacy naming reference
- [Database Design](docs/database/DATABASE_DESIGN.md) — ERD, core tables, UUID/FK design, composite performance indexes
- [API Documentation](docs/api/API_DOCUMENTATION.md) — Sanctum endpoints, token abilities, rate limits, JSON payloads
- [Development Guide](docs/development/DEVELOPMENT_GUIDE.md) — Local setup, testing, static analysis, Linux deployment
- [Coding Standards](docs/development/CODING_STANDARDS.md) — PSR-12, architectural boundaries, security & UI rules
- [Contributing Guide](docs/development/CONTRIBUTING.md) — Branching and pull-request verification checklist
- [Changelog](docs/CHANGELOG.md) — Summary of architectural, security, UI/UX, and performance changes

---

## License

Open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT).
