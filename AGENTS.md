# AGENTS.md

Full-stack app: Laravel 13 API (`api/`) + React 19 pnpm/turbo monorepo (`frontend/`).

## Setup
- API: `cd api; composer install; cp .env.example .env; php artisan key:generate; php artisan migrate` (or `composer run setup`, which also runs `npm install` + `npm run build`)
- Frontend: `cd frontend; pnpm install`
- PHP 8.3+ (per `api/composer.json`), Node/pnpm 12.10.1 (pinned `packageManager`)
- API uses SQLite by default in dev (`database/database.sqlite`); run migrations.

## Dev
- API: `cd api; composer run dev` (artisan dev: serve + queue + pail)
- Frontend: `cd frontend; pnpm run dev` (turbo; runs all apps)
- Single app: `cd frontend/apps/<web|platform|admin>; pnpm run dev`

## Build / Lint / Test
- API lint/format: `cd api; vendor/bin/pint --format agent` (repo is not a git checkout, so `--dirty` is unsupported)
- API tests: `cd api; composer run test` (clears config then phpunit) or `vendor/bin/phpunit`; single: `vendor/bin/phpunit --filter=TestName path/to/Test.php`
- Frontend build: `cd frontend; pnpm run build` (turbo, depends on shared build)
- Frontend lint (oxlint, not ESLint): `cd frontend; pnpm run lint` (or per app `pnpm run lint`)
- No frontend test runner configured; verification is `tsc -b` + lint. Build `@aipt/shared` before app typecheck.

## Structure
- `api/` Laravel app; entry `artisan`, routes `routes/`, models `app/`
- PSR-4 autoload covers `App\Modules\CentralModule\v1\`, `TenantModules\v1\`, `TenantTransactional\v1\` under `app/Modules/.../v1/`
- `frontend/apps/{web,platform,admin}` independent Vite+React apps, share `@aipt/shared` (`frontend/packages/shared`, built via `tsc`)
- `frontend/pnpm-workspace.yaml` includes `apps/*` and `packages/*`

## Conventions
- Laravel Boost guidelines live in `api/AGENTS.md`; read before editing PHP
- Use `php artisan make: --no-interaction` for new files; migrations must redeclare all prior column attributes
- Casts prefer `casts()` method over `$casts` property
- Streamlined Laravel 11+ structure: middleware/exceptions/routing in `bootstrap/app.php`, service providers in `bootstrap/providers.php` (no `app/Http/Kernel.php`)
- Tenant provisioning: creating a Company creates a company-level subdomain + schema (public) + database; registering a fiscal year creates a fiscal-year schema
- JWT auth via `php-open-source-saver/jwt-auth`; guards/providers are `users`, `platform_users`, and `tenant_users` (TenantUser model)
- After PHP edits run Pint; after frontend edits run oxlint

## Frontend conventions (enforced)
- Tailwind 4, TanStack Router, oxlint. Env vars prefixed `VITE_`
- All frontend models mapped using Zod schemas
- Routes only pre-load data via `useQueryOptions` imported from `features/`, with error/warning handling
- Auth via auth context provider consumed through TanStack Router (not prop drilling)

## Working data flow and database associations
- Central PostgreSQL database (`central` connection):
  - `companies` stores the tenant root row (`tenant_id` = owner/tenant user id) and each company row (`tenant_id` = root company id). It stores `database_name`, `schema_name`, `domain`, `subdomain`, `settings` JSON, and `fiscal_year`.
  - Company timezone lives only in `companies.settings.timezone` (fallback `database_timezone`, then `Asia/Kolkata`). There is no `companies.timezone` column.
  - `fiscal_year_registry` is removed. Fiscal years live only in each company database. Do not add central fiscal-year metadata copies.
  - `tenants` is the tenant user table used by JWT auth.
- Each company has its own PostgreSQL database on the `company` connection:
  - `public.fiscal_years` is the single source of truth for fiscal years (`id`, `company_id`, `name`, `schema_name`, dates, `status` active/inactive). API `open/closed` maps from active/inactive.
  - `public.users` and `public.user_fiscal_years` store company users and each user's selected fiscal year.
  - Each fiscal year has a schema such as `fy_2026_27`; fiscal tables live in that schema (search path `<schema>, public`).
- Request/context flow:
  - `api/app/Http/Middleware/ResolveTenant.php` resolves tenant/company from host, `X-Tenant-Domain`, or `X-Tenant-Slug`.
  - `api/app/Http/Middleware/EnsureTenantTokenDomain.php` checks the JWT domain against the resolved company/domain. Platform tokens are exempt.
  - `api/app/Http/Middleware/ResolveContext.php` binds the request to the domain company and calls `TenantDatabaseManager::configure()`.
  - `api/app/Services/TenantDatabaseManager.php` selects the company database and active fiscal-year schema, and applies company PHP/Laravel/PostgreSQL session timezone.
- Company and fiscal-year writes:
  - `api/app/Services/TenantProvisioner.php` creates company databases, schemas, default fiscal years, and `withCompanyDatabase()` temporary connections.
  - `api/app/Modules/CentralModule/v1/Company/Services/CompanyService.php` handles tenant company CRUD, database start/update/remove, and fiscal years read/write through `withCompanyDatabase()`.
  - `api/app/Modules/CentralModule/v1/Platform/Services/PlatformUserService.php` handles platform admin company/fiscal-year operations and dashboard counts from company databases.
  - `api/app/Modules/BaseModules/v1/FiscalYear/Services/FiscalYearService.php` and `api/app/Modules/TransactionModules/v1/ERP/Services/FiscalYearService.php` create fiscal-year rows/schemas in the company database.
  - `api/app/Console/Commands/TenantMigrate.php` resolves the fiscal-year schema from company DB `public.fiscal_years`.
- Database backup and restore:
  - API service: `api/app/Services/DatabaseBackupService.php` stores JSON snapshots under `api/storage/app/database-backups/{companyId}/` (all `public` tables and `fy_*` schemas).
  - API controller: `api/app/Modules/CentralModule/v1/Company/Controllers/Api/DatabaseBackupController.php`.
  - Tenant/company endpoints: `/api/v1/tenant/companies/{company}/database/backups` (list/create/restore/download).
  - ERP current-company endpoints: `/api/v1/company/database/backups` (list/create/restore/download).
  - Frontend: tenant dashboard company Configure panel (`frontend/apps/platform/src/features/dashboard/components/database-backup-panel.tsx`) and ERP menu page `/backups` (`frontend/apps/web/src/routes/backups.tsx`, nav item in `frontend/apps/web/src/lib/navigation.ts`).
- API responses and errors:
  - Use `api/app/Http/Resources/SuccessResource.php` and `SuccessCollection.php` for API data responses. Both return `{status, code, message, data}` and use the body code as HTTP status by default.
  - API exceptions are rendered as `{status: false, code, message, errors?}` with matching HTTP status in `api/bootstrap/app.php` (422 validation, 401 auth, 403 authz, 404 missing, 405 method, 429 throttle, 500 unknown).
- Recent schema migrations: `2026_12_30_030000_remove_timezone_column_from_companies_table`, `2026_12_30_040000_drop_fiscal_year_registry_table`, `2026_12_30_050000_drop_code_unique_from_companies`, `2026_12_30_060000_add_fiscal_year_to_companies_table`.
