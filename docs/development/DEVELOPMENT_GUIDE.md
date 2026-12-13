# Development Guide

## 1. Prerequisites

- **PHP**: 8.0 – 8.3 (Docker production image uses PHP 8.2; local CLI tested on PHP 8.3)
- **Composer**: 2.x
- **Node.js**: 18+ and npm
- **Database**: MySQL 5.7+ / 8.0+ (SQLite PHP extension `pdo_sqlite` required for running the automated Pest test suite)

## 2. Local Setup

```bash
# 1. Clone and enter repository
git clone <repository-url>
cd pss1-main

# 2. Install PHP and JavaScript dependencies
composer install
npm install

# 3. Configure environment
cp .env.example .env
php artisan key:generate
```

Update `.env` with your local database credentials (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), mail settings, and optional `GEMINI_API_KEY` (only needed if using `textCorrectionService` / AI helpers).

```bash
# 4. Run database migrations (NEVER run migrate:fresh on staging/production)
php artisan migrate

# 5. Seed initial roles, permissions, and reference data (local dev only)
php artisan db:seed

# 6. Build frontend assets
npm run dev       # Vite dev server with HMR
npm run build     # Production bundle to public/build/

# 7. Start local server
php artisan serve
```

## 3. Running Automated Tests

Automated tests run via **Pest** against an isolated in-memory SQLite database configured in `phpunit.xml` (safe to run without touching your MySQL development database):

```bash
# Run full test suite
./vendor/bin/pest --no-coverage

# Run a single test file
./vendor/bin/pest --no-coverage tests/Unit/PestRiskCalculatorTest.php

# Run Laravel Artisan test wrapper
php artisan test
```

## 4. Static Analysis & Code Quality

```bash
# PHP syntax check across app/
find app -name '*.php' -exec php -l {} \;

# Larastan / PHPStan static analysis
./vendor/bin/phpstan analyse app

# Laravel Pint code formatting
./vendor/bin/pint --test

# Verify route registration
php artisan route:list
```

## 5. Production Deployment (Linux)

Because the production server runs **Linux** (case-sensitive filesystem):

1. Ensure all PHP class imports match exact filenames (e.g., `App\Models\district`, `App\Models\As_center`, `App\Services\toPDFService`, `App\Http\Controllers\Api\allDetailsController`).
2. Compile production assets before release:
   ```bash
   npm ci
   npm run build
   ```
3. Run additive migrations safely:
   ```bash
   php artisan migrate --force
   ```
4. Warm Laravel caches:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
5. Configure cron for the Laravel scheduler (`* * * * * cd /path-to-app && php artisan schedule:run >> /dev/null 2>&1`) so `RunEveryFriday` executes every Friday at 08:00.
6. Ensure `mysqldump` is installed in the PHP runtime container/host if admins use the `/admin/database` backup export.
