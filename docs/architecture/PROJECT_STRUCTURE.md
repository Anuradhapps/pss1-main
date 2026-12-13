# Project Structure

This document maps the directory layout and module boundaries of the National Pest Surveillance System (`pss1-main`).

```
pss1-main/
├── app/
│   ├── Charts/                       # LarapexCharts / ApexCharts builders (AllSeasonChart, ChartAi, ChartASC, ChartDistrict, ChartProvince, ChartSeason)
│   ├── Console/
│   │   ├── Commands/                 # Scheduled & utility Artisan commands (RunEveryFriday, ClearLogCommand, MakeDatabaseCommand)
│   │   └── Kernel.php                # Console schedule registration
│   ├── Exports/                      # Maatwebsite Excel export classes (UsersExport, SentEmailsExport)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/                  # Sanctum-authenticated JSON endpoints (allDetailsController)
│   │   │   ├── Auth/                 # Login, Register, Password Reset, Join invitation, 2FA controllers
│   │   │   ├── AllDetailsController.php
│   │   │   ├── ChartController.php
│   │   │   ├── CollectorController.php
│   │   │   ├── DatabaseBackupController.php
│   │   │   ├── PestController.php
│   │   │   ├── PestDataCollectController.php
│   │   │   ├── ReportController.php
│   │   │   ├── RiceSeasonController.php
│   │   │   └── UserController.php
│   │   ├── Livewire/
│   │   │   ├── Admin/                # Dashboard, Users, Roles, AuditTrails, SentEmails, Settings, Programs
│   │   │   ├── Chart/                # Interactive Chart.js comparison components (season, temp, rain, variety, combined)
│   │   │   ├── Collector/            # CollectorLivewire directory + map
│   │   │   ├── DeputyDirector/       # DeputyDashboard
│   │   │   ├── ExtensionAndTrainingDirector/ # DashboardExtensionAndTrainingDirector
│   │   │   ├── Graph/                # WeeklyPestGraph
│   │   │   ├── PDA/                  # Pdadash
│   │   │   ├── Base.php              # Shared Livewire permission & pagination base component
│   │   │   ├── LocationManager.php   # 4-level admin location hierarchy CRUD (Province -> District -> ASC -> AI Range)
│   │   │   ├── MapView.php           # Leaflet interactive map component
│   │   │   ├── PestMemoCard.php      # 7-day district pest density summary card
│   │   │   └── SeasonSelect.php      # Cascading season/location filter dropdowns
│   │   ├── Middleware/               # ActiveUser, IpCheckMiddleware, NoCache, Role, etc.
│   │   ├── Requests/
│   │   │   ├── Reports/              # ExportPestDataRequest
│   │   │   └── Surveillance/         # Store/UpdatePestDataRequest, Store/UpdateCollectorRequest, StorePestRequest
│   │   ├── Resources/                # UserResource, CollectorResource
│   │   ├── helpers.php               # Global auth/role/permission/storage helpers
│   │   └── Kernel.php                # Global & route middleware stack
│   ├── Mail/                         # Mailable classes (invitations, alerts)
│   ├── Models/
│   │   ├── Roles/                    # Role, Permission, PermissionRole, RoleUser
│   │   ├── AiRange.php
│   │   ├── As_center.php             # Legacy filename preserved for Linux PSR-4 compatibility
│   │   ├── AuditTrail.php
│   │   ├── Collector.php
│   │   ├── CommonDataCollect.php
│   │   ├── ConductedProgram.php
│   │   ├── district.php              # Legacy lowercase filename preserved for Linux PSR-4 compatibility
│   │   ├── Notification.php
│   │   ├── Pest.php
│   │   ├── PestDataCollect.php
│   │   ├── Province.php
│   │   ├── Region.php
│   │   ├── RiceSeason.php
│   │   ├── SentEmail.php
│   │   ├── Setting.php
│   │   └── User.php
│   ├── Policies/                     # CollectorPolicy, CommonDataCollectPolicy, PestPolicy
│   ├── Providers/                    # AppServiceProvider, AuthServiceProvider, RouteServiceProvider, etc.
│   └── Services/
│       ├── Surveillance/             # Core domain services:
│       │   ├── CollectorDirectoryService.php
│       │   ├── PestDataService.php
│       │   ├── PestRiskCalculator.php
│       │   └── RiceSeasonService.php
│       ├── PestAlertNotificationService.php
│       ├── PestInfoService.php
│       ├── textCorrectionService.php # Legacy camelCase filename preserved
│       └── toPDFService.php          # Legacy camelCase filename preserved
├── config/                           # Laravel, Sanctum, Livewire, DomPDF, Excel, Gemini configs
├── database/
│   ├── factories/                    # Model factories for testing
│   ├── migrations/                   # Ordered schema + performance index migrations
│   └── seeders/                      # Role, Permission, User, and Location seeders
├── docs/                             # Engineering documentation
│   ├── api/
│   ├── architecture/
│   ├── database/
│   ├── development/
│   └── CHANGELOG.md
├── resources/
│   ├── css/                          # theme.css (NPSS public health color tokens & chart styling)
│   ├── js/                           # app.js (Alpine.js, Chart.js global defaults, dark/light theme sync)
│   ├── sass/                         # app.scss & Tailwind layers (typography, buttons, forms, tables)
│   └── views/
│       ├── auth/                     # Login, Register, Password Reset, Join, 2FA views
│       ├── chart/                    # Analytics & comparison views
│       ├── collectors/               # Collector CRUD views
│       ├── components/               # Reusable Blade components (ui/*, headings/*, form/*, modal, tabs)
│       ├── errors/                   # Styled 401, 404, 500 error pages
│       ├── layouts/                  # app.blade.php, guest.blade.php, minimal.blade.php
│       ├── livewire/                 # Livewire component templates
│       ├── pest/                     # Pest catalog views
│       ├── pestData/                 # Weekly pest observation CRUD views
│       └── report/                   # Reports dashboard & DomPDF templates
├── routes/
│   ├── api.php                       # Sanctum REST API endpoints
│   ├── console.php                   # Artisan closure commands
│   └── web.php                       # Web application routes grouped by role
└── tests/
    ├── Feature/                      # HTTP, Auth, RBAC, Policy, Livewire, and API tests
    └── Unit/                         # PestRiskCalculator, RiceSeasonService, Notification, PDF, Blade component tests
```

## Legacy Naming Conventions Preserved for Linux Compatibility

Several pre-existing filenames do not follow strict StudlyCase. They are intentionally preserved to avoid breaking external references, Composer PSR-4 autoloading on case-sensitive Linux filesystems, or existing database column contracts:

| File | Class / Symbol | Notes |
|------|----------------|-------|
| `app/Models/district.php` | `App\Models\district` | Always import as `App\Models\district` (lowercase `d`). |
| `app/Models/As_center.php` | `App\Models\As_center` | Agrarian Service Center model. |
| `app/Http/Controllers/Api/allDetailsController.php` | `App\Http\Controllers\Api\allDetailsController` | API endpoint controller for `/api/all-details`. |
| `app/Services/toPDFService.php` | `App\Services\toPDFService` | Regional collector PDF data extractor. |
| `app/Services/textCorrectionService.php` | `App\Services\textCorrectionService` | Gemini text correction helper. |
| `common_data_collects.numbrer_r_day` | DB column | Spelling retained to protect live production data. |
