# Contributing Guide

Thank you for contributing to the **National Pest Surveillance System (NPSS)**. Follow this workflow to keep the codebase reliable, secure, and maintainable.

## 1. Branching Strategy

- Create feature or bugfix branches from `main`:
  - `feature/<short-description>`
  - `fix/<short-description>`
  - `docs/<short-description>`
- Keep commits focused and descriptive. Never commit `.env`, database dumps, or `node_modules/`.

## 2. Development Checklist

Before opening a pull request, verify every item below:

1. **Syntax & Static Analysis**
   - `php -l` passes on all modified PHP files.
   - `./vendor/bin/phpstan analyse app` passes without new errors.
2. **Automated Tests**
   - Add or update Unit tests (`tests/Unit/`) for new domain logic/services.
   - Add or update Feature tests (`tests/Feature/`) for new routes, Form Requests, Policies, and Livewire workflows.
   - Run the full suite: `./vendor/bin/pest --no-coverage` (must be 100% passing).
3. **Frontend Assets**
   - If CSS, SCSS, JS, or Blade classes changed, run `npm run build` and verify zero Vite build errors.
   - Verify desktop and mobile responsiveness in both light and dark modes.
4. **Linux Case Sensitivity**
   - Confirm every new file and `use` import matches PSR-4 casing exactly (and existing legacy classes like `App\Models\district` preserve exact casing).
5. **Database Safety**
   - New schema changes must be delivered as additive migrations in `database/migrations/` without altering historical migrations.
6. **Documentation**
   - Update relevant files in `docs/` (`SYSTEM_ARCHITECTURE.md`, `API_DOCUMENTATION.md`, `DATABASE_DESIGN.md`, `CHANGELOG.md`) when adding endpoints, services, or schema changes.
