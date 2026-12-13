# System Architecture — National Pest Surveillance System (NPSS)

## 1. Platform Overview

The **National Pest Surveillance System (NPSS)** is a Laravel 9 + Livewire 2 enterprise public-health/agricultural surveillance platform built for the **Sri Lanka Department of Agriculture — National Plant Protection Service**. Field collectors record weekly rice-pest observations across 10 sampled paddy locations per plot, and the platform computes standardized damage risk codes (`0, 1, 3, 5, 7, 9`), triggers critical outbreak alerts (codes `7` and `9`), generates provincial/regional PDF memos and Excel datasets, and provides role-specific analytics dashboards.

## 2. High-Level Architecture

```
Browser (Tailwind CSS 3.4 + Alpine.js 3 + Livewire 2 + Chart.js 4 + Leaflet 1.9 + ApexCharts)
        │
        ▼ HTTP / HTTPS (CSRF, Rate Limiting, HandleCors)
┌────────────────────────────────────────────────────────────────────────────┐
│ Middleware Pipeline                                                        │
│ - Illuminate\Http\Middleware\HandleCors (built-in Laravel 9 CORS)          │
│ - auth / auth:sanctum                                                      │
│ - activeUser (blocks inactive accounts)                                    │
│ - IpCheckMiddleware (enforces office-login IP allowlist when configured)   │
│ - role:{role} (enforces 5-role RBAC boundaries)                            │
└────────────────────────────────────┬───────────────────────────────────────┘
                                     ▼
┌────────────────────────────────────────────────────────────────────────────┐
│ Presentation & HTTP Boundary                                               │
│ - Controllers (thin request orchestration + Form Requests + Policies)      │
│ - Livewire 2 Components (Admin, Collector, DeputyDirector, PDA, ETD, Maps) │
│ - API Resources (UserResource, CollectorResource)                          │
│ - Blade Design System (components/ui/*, components/headings/*, layouts/*)  │
└────────────────────────────────────┬───────────────────────────────────────┘
                                     ▼
┌────────────────────────────────────────────────────────────────────────────┐
│ Domain Services Layer (`app/Services/`)                                    │
│ - Surveillance\PestRiskCalculator  (Single source of truth for risk codes) │
│ - Surveillance\RiceSeasonService   (Yala & Maha season date resolution)    │
│ - Surveillance\PestDataService     (Transactional writes + critical alerts)│
│ - Surveillance\CollectorDirectoryService (Unified director PDF formatting) │
│ - PestInfoService                  (AI/summary aggregation)                │
│ - PestAlertNotificationService     (In-app high-risk alerts for codes 7/9) │
│ - toPDFService                     (Regional collector list extraction)    │
│ - textCorrectionService            (Gemini-assisted text cleanup)          │
└────────────────────────────────────┬───────────────────────────────────────┘
                                     ▼
┌────────────────────────────────────────────────────────────────────────────┐
│ Data Access & Persistence                                                  │
│ - Eloquent ORM (`app/Models/*`) with eager loading & composite indexes     │
│ - Policies (`CollectorPolicy`, `CommonDataCollectPolicy`, `PestPolicy`)    │
│ - MySQL (production) / SQLite in-memory (automated Pest tests)             │
│ - Application Cache (permissions, 7-day dashboard KPIs, settings, charts)  │
└────────────────────────────────────────────────────────────────────────────┘
```

## 3. Role-Based Access Control (RBAC)

Five operational roles govern route groups, Livewire views, and policy authorization:

| Role | Route Prefix | Primary Responsibilities |
|------|--------------|--------------------------|
| `admin` | `/admin/*` | System settings, user & role management, audit trails, location hierarchy CRUD (`LocationManager`), pest catalog CRUD, national analytics, PDF/Excel reports, database backups. |
| `collector` | `/collector/*` | Seasonal plot registration (`Collector`), weekly 10-point field pest data entry (`CommonDataCollect` + `PestDataCollect`), viewing/editing own records. |
| `deputyDirector` | `/deputy` | District-scoped provincial collector monitoring (`region_id = 1`), pest summaries, collector modal analytics, PDF directory export. |
| `pda` | `/pda` | Province-scoped collector monitoring across constituent districts (`region_id = 1`), filterable by district/AI range/season, PDF directory export. |
| `extensionAndTrainingDirector` | `/extensionAndTrainingDirector` | Inter-provincial collector oversight (`region_id = 2`), weekly pest memo cards, collector rankings, PDF directory export. |

## 4. Core Surveillance Workflows

### 4.1 Cropping Season Resolution (`RiceSeasonService`)
Sri Lanka paddy cultivation follows two annual seasons:
- **Yala Season**: March 1 – September 30 (`seasonId`: `{YYYY}{YYYY}`, e.g., `20252025`).
- **Maha Season**: October 1 – February 28/29 of the next year (`seasonId`: `{YYYY}{YYYY+1}`, e.g., `20252026`).

### 4.2 Standardized Pest Risk Scoring (`PestRiskCalculator`)
All controllers, Livewire components, PDF reports, and charts delegate pest code computation to `App\Services\Surveillance\PestRiskCalculator`.

- **Valid Scale Codes**: `0` (None), `1` (Very Low), `3` (Low), `5` (Economic Threshold), `7` (High), `9` (Critical).
- **Gall Midge, Leaffolder, Yellow Stem Borer**: Computed from `(pestTotal / tillerTotal) * 100`.
- **BPH+WBPH**: Computed from `pestTotal / tillerTotal` (count per tiller, not percentage).
- **Paddy Bug**: Computed from `pestTotal / 10` (further divided by `collectorCount` during multi-collector aggregation).
- **Thrips**: Directly recorded as a risk code and snapped via `getNearestCode()` when averaged.

### 4.3 Critical Outbreak Alerting (`PestDataService` + `PestAlertNotificationService`)
When `PestDataService::createRecord()` or `updateRecord()` saves a weekly surveillance entry inside a database transaction, any pest scoring code `7` or `9` automatically dispatches in-app `Notification` alerts to users holding `admin`, `deputyDirector`, `pda`, or `extensionAndTrainingDirector` roles.

### 4.4 Scheduled Surveillance Automation (`app/Console/Kernel.php`)
- `App\Console\Commands\RunEveryFriday` runs every Friday at `08:00` (`->fridays()->at('08:00')`) to evaluate weekly pest data and dispatch automated notifications.

## 5. Security Architecture

- **Authentication**: Session auth with optional/forced TOTP Two-Factor Authentication (`robthree/twofactorauth`, server-side session secret verification, `throttle:10,1` rate limiting).
- **Invitation Onboarding**: `PUT /join/{id}` verifies `invite_token` using constant-time `hash_equals()` before password validation or account activation, and clears `invite_token` upon completion.
- **Authorization**: Backend Laravel Policies (`CollectorPolicy`, `CommonDataCollectPolicy`, `PestPolicy`), `Role` middleware, Livewire `Base::abort_if_cannot()` permission checks, and `is_admin()` guards in `LocationManager`.
- **API Protection**: Laravel Sanctum personal access tokens with explicit `user:read` abilities, named rate limiters (`api-login`, `api-register`), and `CollectorResource`/`UserResource` serialization to prevent raw model exposure.
- **Hidden Sensitive Attributes**: `User::$hidden` excludes `password`, `remember_token`, `two_fa_secret_key`, and `invite_token`.
- **Linux Portability**: All PSR-4 namespaces, class references, and Blade view paths match exact filesystem casing for Linux deployments (notably `App\Models\district`).
