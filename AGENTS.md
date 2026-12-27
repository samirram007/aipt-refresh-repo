# AGENTS.md

Full-stack app: Laravel 13 API (`api/`) + React 19 monorepo (`frontend/`).

## Setup
- API: `cd api; composer install; cp .env.example .env; php artisan key:generate; php artisan migrate` (or `composer run setup`)
- Frontend: `cd frontend; pnpm install`
- PHP 8.3+, Node/pnpm 12.10.1 (pinned via packageManager).

## Dev
- API: `cd api; composer run dev` (artisan dev, concurrently serves + queue + pail)
- Frontend: `cd frontend; pnpm run dev` (turbo; runs all apps)
- Single app: `cd frontend/apps/<web|platform|admin>; pnpm run dev`

## Build / Lint / Test
- Frontend build: `cd frontend; pnpm run build` (turbo, depends on shared build)
- Frontend lint (oxlint, not ESLint): `cd frontend; pnpm run lint` (or per app `pnpm run lint`)
- API lint/format: `cd api; vendor/bin/pint --dirty --format agent`
- API tests: `cd api; composer run test` (clears config then phpunit) or `vendor/bin/phpunit`; single: `vendor/bin/phpunit --filter=TestName path/to/Test.php`
- No frontend test runner configured; verification is `tsc -b` + lint.

## Structure
- `api/` Laravel app; entry `artisan`, routes `routes/`, models `app/`.
- `frontend/apps/{web,platform,admin}` independent Vite+React apps, share `@aipt/shared` (`frontend/packages/shared`, built via `tsc`).
- `frontend/pnpm-workspace.yaml` includes `apps/*` and `packages/*`.

## Conventions
- Laravel Boost guidelines live in `api/AGENTS.md` / `api/CLAUDE.md`; read before editing PHP.
- Use `php artisan make:` for new files; migrations must redeclare all prior column attributes.
- Casts prefer `casts()` method over `$casts` property.
- Frontend uses Tailwind 4, TanStack Router, oxlint. Env vars prefixed `VITE_`.
- After PHP edits run Pint; after frontend edits run oxlint.

## Frontend conventions (enforced)
- All frontend models mapped using Zod schemas.
- Routes only pre-load data via `useQueryOptions` imported from `features/`, and must include proper error/warning handling.
- Auth is provided through an auth context (provider), consumed via TanStack Router system (not prop drilling).
- `frontend` uses pnpm workspaces + turbo; shared package must be built before app typecheck.
- API uses SQLite by default in dev (`database/database.sqlite`); run migrations.
- JWT auth via `php-open-source-saver/jwt-auth`.