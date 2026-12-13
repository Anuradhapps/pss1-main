# Coding Standards

All contributions to the National Pest Surveillance System must adhere to **PSR-12**, Laravel 9 conventions, and the architectural rules below.

## 1. PHP & Laravel Conventions

- Declare `declare(strict_types=1);` in all new PHP classes.
- Use explicit parameter and return types on new services, Form Requests, Policies, and API Resources.
- Format code with **Laravel Pint** (`./vendor/bin/pint`) before committing.
- Verify static analysis passes with `./vendor/bin/phpstan analyse app`.

## 2. Separation of Concerns

| Layer | Allowed Responsibilities | Forbidden Patterns |
|-------|--------------------------|--------------------|
| **Controllers** | HTTP orchestration, calling Form Requests, calling `$this->authorize()`, delegating business workflows to services, returning views/redirects/JSON. | Inline pest risk math, multi-table transactions, duplicated validation rules, raw `dd()`/`dump()`. |
| **Form Requests** | Input validation rules, custom messages, coarse request authorization (`app/Http/Requests/*`). | Database writes or side effects. |
| **Policies** | Record-level and role-based authorization (`app/Policies/*`, registered in `AuthServiceProvider`). | Relying solely on hidden Blade buttons for security. |
| **Domain Services** | Core calculations (`PestRiskCalculator`), season resolution (`RiceSeasonService`), transactional writes (`PestDataService`), shared formatters (`CollectorDirectoryService`). | Returning HTTP redirects or Blade views directly. |
| **Livewire Components** | Reactive UI state, pagination, filtering, calling services. Always enforce `abort_if_cannot(...)` or `abort_unless(is_admin(), 403)` on privileged actions and allowlist `$sortField`. | Unbounded queries, unvalidated dynamic `orderBy($this->sortField)`, trusting client-supplied IDs without scoping. |
| **Blade Views** | Presentation markup and reusable `<x-ui.*>` / `<x-headings.*>` components. | Direct `\App\Models\*` database queries inside templates or unescaped `{!! ... !!}` rendering of user input. |
| **API Resources** | Explicit JSON response serialization (`UserResource`, `CollectorResource`). | Returning raw `User` Eloquent models in API payloads. |

## 3. Linux Case-Sensitivity Rules

The production server runs Linux. Every `use` statement, class name, Livewire component alias, and Blade view path MUST match the exact casing on disk:
- Model `app/Models/district.php` → always import `App\Models\district` (lowercase `d`).
- Model `app/Models/As_center.php` → always import `App\Models\As_center`.
- Service `app/Services/toPDFService.php` → always import `App\Services\toPDFService`.
- Service `app/Services/textCorrectionService.php` → always import `App\Services\textCorrectionService`.

## 4. Security & Data Integrity Rules

- Always use Eloquent/Query Builder bindings; never concatenate user input into raw SQL or `orderBy` columns without an explicit allowlist.
- Always use `POST` with `@csrf` for state-changing actions (including logout).
- Never log or return raw exception messages, stack traces, passwords, 2FA secrets, or invite tokens in API responses.
- Never modify already-deployed migrations or run `migrate:fresh` / `db:wipe` / `truncate` against shared or production databases.

## 5. Frontend & UI Consistency

- Use the semantic NPSS design tokens defined in `resources/css/theme.css` (`--color-primary`, `--color-primary-hover`, slate surfaces, dark-mode variants).
- Keep all base typography resets inside `@layer base` in `resources/sass/typography.scss` so Tailwind spacing and font utilities are never overridden.
- Register new Chart.js charts without overriding global dark/light defaults configured in `resources/js/app.js`.
