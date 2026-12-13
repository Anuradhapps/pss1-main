# Database Design

## 1. Overview

The NPSS database uses **MySQL** in production and **SQLite (`:memory:`)** during automated Pest tests. User, Role, Permission, Audit Trail, Notification, and Sanctum Personal Access Token tables use **UUID primary keys** (`char(36)`), while agricultural surveillance tables use auto-incrementing big integer primary keys (except `rice_seasons`, which uses semantic integer IDs such as `20252025` for 2025 Yala and `20252026` for 2025/2026 Maha).

## 2. Entity-Relationship Overview

```
users (UUID) ──< role_user >── roles (UUID) ──< permission_role >── permissions (UUID)
  │
  ├──< audit_trails (UUID)
  ├──< notifications (UUID)
  ├──< personal_access_tokens (uuidMorphs tokenable)
  └──< collectors
         ├──> rice_seasons (rice_season_id)
         ├──> regions (region_id: 1=Provincial, 2=Inter-Provincial, 3=Mahaweli)
         ├──> provinces (province)
         ├──> districts (district) ──> provinces (province_id)
         ├──> as_centers (asc) ──> districts (district_id)
         ├──> ai_ranges (ai_range) ──> as_centers (as_center_id)
         └──< common_data_collects (collector_id, user_id)
                └──< pest_data_collects (common_data_collectors_id)
```

## 3. Core Tables

### 3.1 Identity & Access Control

| Table | Primary Key | Key Columns | Notes |
|-------|-------------|-------------|-------|
| `users` | `id` (UUID) | `name`, `slug`, `email` (unique), `password`, `is_active`, `is_office_login_only`, `two_fa_active`, `two_fa_secret_key`, `invite_token`, `invited_by`, `invited_at`, `joined_at`, `last_logged_in_at`, `deleted_at` | Soft deletes enabled. Sensitive columns hidden via `User::$hidden`. |
| `roles` | `id` (UUID) | `name`, `label`, `deleted_at` | Core roles: `admin`, `collector`, `deputyDirector`, `pda`, `extensionAndTrainingDirector`. |
| `permissions` | `id` (UUID) | `name`, `label`, `module`, `deleted_at` | Granular admin/module permission keys. |
| `role_user` | `id` (int) | `role_id` (UUID), `user_id` (UUID) | Pivot table linking users and roles. |
| `permission_role` | `id` (int) | `permission_id` (UUID), `role_id` (UUID) | Pivot table linking roles and permissions. |
| `personal_access_tokens` | `id` (bigint) | `tokenable_type`, `tokenable_id` (UUID via `uuidMorphs`), `name`, `token`, `abilities`, `last_used_at` | Custom migration (`2024_09_12_000001`) using `uuidMorphs` with `Sanctum::ignoreMigrations()`. |

### 3.2 Geographic Hierarchy & Reference Tables

| Table | Primary Key | Key Columns | Foreign Keys |
|-------|-------------|-------------|--------------|
| `regions` | `id` | `name` | — (1: Provincial, 2: Inter-Provincial, 3: Mahaweli) |
| `provinces` | `id` | `name` | — |
| `districts` | `id` | `name`, `province_id` | `province_id` → `provinces.id` |
| `as_centers` | `id` | `name`, `district_id` | `district_id` → `districts.id` |
| `ai_ranges` | `id` | `name`, `as_center_id` | `as_center_id` → `as_centers.id` |
| `rice_seasons` | `id` | `name`, `start_date`, `end_date` | Semantic IDs (e.g., `20252025`, `20252026`). |
| `pests` | `id` | `name` | Master pest list (Thrips, Gall Midge, Leaffolder, Yellow Stem Borer, BPH+WBPH, Paddy Bug). |

### 3.3 Surveillance Operations

| Table | Primary Key | Key Columns | Foreign Keys & Notes |
|-------|-------------|-------------|----------------------|
| `collectors` | `id` | `user_id` (UUID), `rice_season_id`, `phone_no`, `region_id`, `province`, `district`, `asc`, `ai_range`, `village`, `gps_lati`, `gps_long`, `rice_variety`, `date_establish`, `established_method` | Cascading foreign keys to `users`, `rice_seasons`, `regions`, `provinces`, `districts`, `as_centers`, `ai_ranges`. |
| `common_data_collects` | `id` | `user_id` (UUID), `collector_id`, `c_date`, `temperature`, `numbrer_r_day`, `growth_s_c`, `otherinfo` | Weekly field visit header. Note legacy column spelling `numbrer_r_day`. |
| `pest_data_collects` | `id` | `common_data_collectors_id`, `pest_name`, `location_1`..`location_10`, `total`, `mean` (decimal 8,2), `code` (int) | Stores one `Number_Of_Tillers` row plus one row per tracked pest per weekly visit. |

### 3.4 Auditing, Communication & Operations

| Table | Primary Key | Purpose |
|-------|-------------|---------|
| `audit_trails` | `id` (UUID) | Tracks user actions (`user_id`, `reference_id`, `title`, `section`, `type`, `link`). |
| `notifications` | `id` (UUID) | In-app notifications (`assigned_to_user_id`, `assigned_from_user_id`, `title`, `link`, `viewed`). |
| `sent_emails` | `id` (UUID) | Logs outgoing emails (`from`, `to`, `cc`, `bcc`, `subject`, `body`). |
| `settings` | `id` (UUID) | Key-value application configuration (`key`, `value`, e.g., `app_name`, `is_forced_2fa`, `ips`, `loginLogo`). |
| `conducted_programs` | `id` | Field training and extension programs conducted by district. |

## 4. Performance Indexes

Migration `2026_07_19_000000_add_performance_indexes_to_collectors_and_audit_trails_tables.php` adds targeted indexes to accelerate dashboards, exports, and audit queries:
- `collectors`: `(rice_season_id, district)`, `(rice_season_id, province)`, `(region_id, district)`, `(user_id, rice_season_id)`
- `common_data_collects`: `(collector_id, c_date)`, `(c_date)`
- `pest_data_collects`: `(common_data_collectors_id, pest_name)`
- `audit_trails`: `(created_at)`, `(user_id, created_at)`

## 5. Production Schema Policy

- Never run destructive commands (`migrate:fresh`, `db:wipe`, `truncate`) against production or staging databases.
- Always create new additive migrations for schema changes; do not edit already-deployed historical migrations.
- Preserve legacy column names (`numbrer_r_day`, `common_data_collectors_id`, `asc`, `district`) to maintain backwards compatibility with existing production datasets.
