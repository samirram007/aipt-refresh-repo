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
