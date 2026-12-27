# Project Knowledge: Freebuff

## What This Project Is
A full-stack Laravel + React application with:
- **Laravel API** (`api/`) - Backend framework
- **3 React apps** (`frontend/apps/`) - web, platform, admin
- **Shared types** (`frontend/packages/shared/`) - TypeScript shared package

## Key Directories
- `api/` - Laravel app (artisan, routes, models, storage)
- `frontend/apps/web/` - Web React app (Vite, React 19, Tailwind)
- `frontend/apps/platform/` - Platform React app (same stack)
- `frontend/apps/admin/` - Admin React app (same stack)
- `frontend/packages/shared/` - Shared TypeScript types

## Commands
| Action | Command |
|--------|---------|
| Install | `composer install` && `pnpm install` |
| Dev | `php artisan serve` (Laravel) + `pnpm run dev` (frontend) |
| Build | `pnpm run build` (frontend) + Laravel production build |
| Lint | `pnpm run lint` (oxlint on frontend) |
| Test | `vendor/bin/phpunit` (Laravel) + `pnpm run lint` (frontend) |

## Conventions & Gotchas
- Uses **pnpm workspaces** for monorepo management
- **Vite + React 19 + TypeScript 7.1** + **Tailwind CSS 4.0**
- Linting with **oxlint** (not ESLint)
- Each React app is independent but shares `@aipt/shared` types
- Laravel Boost recommended for AI workflow enhancement