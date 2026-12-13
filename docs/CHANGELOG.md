# Changelog

All notable changes to the National Pest Surveillance System (NPSS) are documented in this file.

## [Unreleased] — Modernization, Architecture & Security Release (`fix/audit-security-and-bugs`)

### Architecture & Domain Services
- Extracted `App\Services\Surveillance\PestRiskCalculator` as the single authoritative source of truth for all rice pest risk scoring (`0, 1, 3, 5, 7, 9`), removing duplicated scoring logic across `PestDataCollectController`, `PestInfoService`, `ReportController`, `ChartController`, and `WeeklyPestGraph`.
- Extracted `App\Services\Surveillance\RiceSeasonService` for Sri Lanka Yala/Maha cropping season resolution (including leap-year handling).
- Extracted `App\Services\Surveillance\PestDataService` to wrap weekly surveillance creation/updates in database transactions and dispatch critical alerts (codes `7` and `9`).
- Extracted `App\Services\Surveillance\CollectorDirectoryService` to eliminate duplicated PDF collector array transformation across `DeputyDashboard`, `Pdadash`, and `DashboardExtensionAndTrainingDirector`.
- Added Form Requests (`StorePestDataRequest`, `UpdatePestDataRequest`, `StoreCollectorRequest`, `UpdateCollectorRequest`, `StorePestRequest`, `ExportPestDataRequest`).
- Added Laravel Policies (`CommonDataCollectPolicy`, `PestPolicy`) alongside `CollectorPolicy`, registered in `AuthServiceProvider`.
- Added API Resources (`UserResource`, `CollectorResource`) and applied them in `Api\allDetailsController`.
- Replaced abandoned `\Fruitcake\Cors\HandleCors` in `app/Http/Kernel.php` with Laravel 9's built-in `\Illuminate\Http\Middleware\HandleCors`.

### Security Hardening
- Fixed `PUT /join/{id}` account takeover by enforcing constant-time `hash_equals()` verification of `invite_token` prior to validation and clearing the token upon completion.
- Protected sensitive `User` attributes (`password`, `remember_token`, `two_fa_secret_key`, `invite_token`) via `User::$hidden`.
- Removed unauthenticated `/api/pest-data` endpoint and placed `/api/all-details` behind `auth:sanctum`.
- Fixed guest bypass in `cannot()` helper, server-side 2FA session secret handling, `POST` logout CSRF protection, rate throttling on 2FA and API auth routes, `Profile::update()` privilege escalation, director dashboard `viewCollector()` IDOR scoping, `LocationManager` admin guards, and Livewire `$sortField` allowlists.
- Eliminated XSS sinks in `map-view.blade.php` and sandboxed `sent-emails/view.blade.php` iframe preview.
- Hardened `DatabaseBackupController` (`mysqldump` with `MYSQL_PWD`), `Dockerfile`, and `.dockerignore`.
- Added UUID-compatible `personal_access_tokens` migration (`uuidMorphs`) with `Sanctum::ignoreMigrations()`.

### Frontend, UI/UX & Performance
- Redesigned application UI around a consistent NPSS Public Health design system (`resources/css/theme.css`, collapsible desktop sidebar, unified headings, badges, modals, tables, forms, empty states, and styled 401/404/500 error pages).
- Standardized all 6 LarapexCharts (`app/Charts/*`) and Chart.js visualizations with live dark/light theme synchronization.
- Fixed unlayered CSS overrides in `resources/sass/typography.scss` (`@layer base`) and applied an 8px spatial grid with mobile touch targets.
- Removed 13 dead controllers/components/views, removed all 11 direct `\App\Models\*` queries from Blade templates, cleaned commented dead code in `ReportController`, and pruned unused npm packages (`aos`, `gsap`, `prismjs`, `filepond`, `axios`, `lodash`), reducing the production JS bundle by **72%** (`353.6 kB` → `99.38 kB`).
- Added composite database performance indexes, query caching (`Base::getPermissions()`, 7-day dashboard KPIs, settings, charts), and N+1 eager-loading fixes.
- Resolved Linux case-sensitivity issues (`App\Models\district`, Livewire/Blade paths) and fixed `RunEveryFriday` schedule (`->fridays()->at('08:00')`) + missing `SentEmailsExport`.

### Testing & Documentation
- Added comprehensive Unit and Feature tests (`PestRiskCalculatorTest`, `RiceSeasonServiceTest`, `JoinSecurityTest`, `PestDataAuthorizationTest`) and repaired legacy Pest tests to achieve a **100% passing test suite**.
- Added grounded engineering documentation under `docs/` (`SYSTEM_ARCHITECTURE.md`, `PROJECT_STRUCTURE.md`, `DATABASE_DESIGN.md`, `API_DOCUMENTATION.md`, `DEVELOPMENT_GUIDE.md`, `CODING_STANDARDS.md`, `CONTRIBUTING.md`, `CHANGELOG.md`) and updated `README.md`.
