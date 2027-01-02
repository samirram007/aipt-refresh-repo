<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== laravel/v13 rules ===

# Laravel 13

- Use `search-docs` for version-specific Laravel documentation and code examples before changes that depend on Laravel APIs or behavior.
- This project uses the streamlined Laravel 11+ structure: register middleware, exceptions, and routing in `bootstrap/app.php` and service providers in `bootstrap/providers.php`. There is no `app/Http/Kernel.php` or `app/Console/Kernel.php`, and commands in `app/Console/Commands/` auto-register.

## Database

- When modifying a column, the migration must include all of the attributes that were previously defined on the column. Otherwise, they will be dropped and lost.

- Laravel allows limiting eagerly loaded records natively, without external packages: `$query->latest()->limit(10);`.

### Models

- Casts can and likely should be set in a `casts()` method on a model rather than the `$casts` property. Follow existing conventions from other models.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>

# Project data flow reference

## Central database (`central` connection, PostgreSQL `erp_central`)
- `companies`: tenant root row and company rows. Root company stores tenant metadata; company rows store `database_name`, `schema_name`, `domain`, `subdomain`, `settings`, `fiscal_year`.
- Unique rules: company name per `tenant_id`; domain and `database_name` across companies. `code` is no longer globally unique.
- Timezone: only `companies.settings->timezone` is authoritative. Read with `Company::resolvedTimezone()`; write via CompanyService/PlatformUserService helpers. Fallback: `database_timezone`, then `Asia/Kolkata`.
- `fiscal_year_registry` was dropped. Never use central fiscal-year metadata as source of truth.
- `tenants`: tenant auth users (JWT guard `tenant`).

## Company database (`company` connection, one PostgreSQL database per company)
- `public.fiscal_years`: fiscal-year source of truth. Columns include `id`, `company_id`, `name`, `schema_name`, `start_date`, `end_date`, `assessment_year`, `status` (active/inactive).
- API maps `status` open/closed to active/inactive. `isActive` = active.
- `public.users` and `public.user_fiscal_years`: company users and selected fiscal year.
- Fiscal-year schemas `fy_*`: hold transactional/fiscal tables. `TenantSchemaManager` creates schemas and runs migrations.
- Postgres session search path is `<fiscal_schema>, public`; PHP/Laravel/PG session timezone comes from company `settings.timezone`.

## File map
- `app/Http/Middleware/ResolveTenant.php`: host/domain/header resolution.
- `app/Http/Middleware/EnsureTenantTokenDomain.php`: domain-locked JWT validation.
- `app/Http/Middleware/ResolveContext.php`: binds company and configures DB context.
- `app/Services/TenantDatabaseManager.php`: selects company DB + fiscal schema from `public.fiscal_years`.
- `app/Services/TenantProvisioner.php`: creates company DB/schema/fiscal year; `withCompanyDatabase()` runs callbacks against a company DB.
- `app/Services/DatabaseBackupService.php`: JSON backup/restore of company DB (public + fy_* schemas) into `storage/app/database-backups/{companyId}/`.
- `app/Modules/CentralModule/v1/Company/Controllers/Api/DatabaseBackupController.php`: tenant and current-company backup APIs.
- `app/Modules/CentralModule/v1/Company/Services/CompanyService.php`: tenant company CRUD/database/fiscal year operations.
- `app/Modules/CentralModule/v1/Platform/Services/PlatformUserService.php`: platform admin company/fiscal year operations and dashboard stats.
- `app/Modules/BaseModules/v1/FiscalYear/Services/FiscalYearService.php`: fiscal-year creation through TenantProvisioner.
- `app/Modules/TransactionModules/v1/ERP/Services/FiscalYearService.php`: fiscal-year row/schema creation in company DB.
- `app/Console/Commands/TenantMigrate.php`: reads schema from company `public.fiscal_years`.
- `app/Http/Resources/SuccessResource.php` / `SuccessCollection.php`: standard `{status, code, message, data}` success responses.
- `bootstrap/app.php`: standardized API exception rendering `{status: false, code, message, errors?}`.

## API endpoints added
- `GET|POST /api/v1/tenant/companies/{company}/database/backups`
- `POST /api/v1/tenant/companies/{company}/database/backups/{backup}/restore`
- `GET /api/v1/tenant/companies/{company}/database/backups/{backup}/download`
- `GET|POST /api/v1/company/database/backups`
- `POST /api/v1/company/database/backups/{backup}/restore`
- `GET /api/v1/company/database/backups/{backup}/download`

## Frontend locations
- Tenant dashboard backup panel: `frontend/apps/platform/src/features/dashboard/components/database-backup-panel.tsx` inside `company-config-panel.tsx`.
- ERP backup page: `frontend/apps/web/src/routes/backups.tsx`; menu item `Database Backup` under Administration in `frontend/apps/web/src/lib/navigation.ts`.
- API client methods: `API.tenant.companies.database.backups/createBackup/restoreBackup/downloadBackup` and `API.companyDatabase.*` in `frontend/packages/shared/src/api.ts`.
