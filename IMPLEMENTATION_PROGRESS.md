# CRM–ERP Implementation Progress

## Architecture assessment
- Existing stack: Laravel 13 API (`api/`), React 19 + TanStack Router web app (`frontend/apps/web`), shared TypeScript package.
- Reused: module structure (`App\Modules\v1\*`), JWT auth, `organizations`/`tenant_users` central tables, route conventions, frontend UI components.
- Fixed: missing auth user model, broken tenant tables/columns, old CRM controllers without tenant scoping, UUID IDs, Pydantic spec replaced by existing Laravel stack as instructed.

## Tenancy and fiscal-year schema
- Central database: organizations, users, tenant_users, companies, tenant_modules.
- One tenant database per organization (`organizations.tenant_database`).
- Tenant master data lives in `public` schema; transactional data lives in a fiscal-year schema (`fy_<fiscal_year_id>`).
- Master migration path: `api/database/module_migrations/master`.
- Fiscal-year migration path: `api/database/module_migrations/fiscal`.
- Commands: `php artisan tenant:migrate {slug} [--fiscal-year-id=ID]`, `php artisan integration:process-outbox`.

## Ported modules
- All reference modules ported under `app/Modules/v1` in repository order (95 modules; Auth module maps to the existing v1 Auth module).
- All `*Purge` modules removed.
- Godown removed/replaced with `StorageUnit`; `StockUnit` remains the unit-of-measure module.
- IDs use UUIDv7 (`HasUuids` in Laravel 13 uses `Str::uuid7()`), migrations use UUID primary/foreign keys.
- All module routes are under `/api/v1/...`.

## CRM and ERP integration
- CRM: leads, contacts, opportunities, quotations, activities, customer timeline.
- ERP: customers, products, price lists, inventory, fiscal years, sales orders, deliveries, invoices, payments.
- Integration layer: contracts + CRM/ERP services, event envelope, transactional outbox, inbox idempotency, retry/backoff, dead-letter failures, CRM event consumer, webhook signature verification.
- Accounting: invoice posting with balanced journal entries, reversals, payment allocation/reversal, exact decimal helpers.
- Authorization: role permission map in `config/crm_erp.php`; tenant/company headers validated server-side.

## Verified
- Backend: `php artisan test` passes, including end-to-end CRM lead → conversion → quotation → sales order → invoice → payment test and cross-tenant/permission checks.
- Frontend: `pnpm run build` passes. CRM forms use TanStack Form with shared Zod schemas.

## Company-scoped multi-tenant layer (2026-12-27)
- Tenant stays the ownership boundary (`companies` table). Companies under a tenant live in `platform_companies` with their own database registry (`company_database_connections`) and fiscal-year schemas (`fiscal_year_registry`).
- Company domains: `tenant_domains.company_id` (nullable). Domain resolution sets both tenant and company on the request; `TenantAuth` passes the domain company as `X-Company-Id` when the client sends no company header.
- Company user access: `company_users` (organization, company, user, role, default, status). `CompanyAccessService` enforces access when a user has explicit grants; users without grants keep tenant-wide access for backward compatibility.
- Company applications: `company_modules` (organization, company, module, enabled). A company can only enable modules the tenant owns. `EnsureModuleEnabled` checks the company override first.
- Platform admin endpoints: company users (list/grant/revoke) and company applications (list/update) under `/api/v1/platform/admin/organizations/{organization}/companies/{company}/...`.
- Migrations are split by module and connection: central `2026_12_27_000810` (domains), `000820` (company users), `000830` (company modules); tenant master `094`/`095`/`097` (VoucherConfig); fiscal `096` (VoucherConfig snapshot).
- `MigrationConstraintTest` checks that all foreign keys point to existing tables and columns, that required unique indexes exist, and that no foreign key uses the removed `organizations` table.
- `scripts/check_constraint_integrity.php` checks the central connection for broken foreign keys, orphan rows and duplicate keys.
- Verified: `CompanyScopeTest` (5 tests), `MigrationConstraintTest` (5 tests) and the full backend suite (45 tests) pass.

## Voucher configuration layer
- New `TenantModules/v1/VoucherConfig` module: classifications, company type overrides, voucher classes, immutable published versions, component registry, configuration resolver/validator, ledger eligibility, calculation/tax/round-off, allocation, numbering policies/series with atomic allocation, entry-schema API.
- Config tables live in the company database `public` schema; vouchers gain configuration snapshot columns in the fiscal schema.
- Not yet wired into voucher save/posting or frontend entry screens.

## Migration layout and order (2026-12-27)
- Migrations are split by connection and module group:
  - `api/database/migrations` - central database (timestamps).
  - `api/database/module_migrations/master` - tenant company database (serial + module).
  - `api/database/module_migrations/fiscal` - tenant fiscal-year schema (serial + module).
- Mixed central files were split: module activation, company user/company application scope, company database registry, fiscal year registry, queue tables, company profile columns, company types, app modules and app module features. Each file now has one module group.
- `MigrationOrderTest` checks the sort order, the `serial_Module_...` naming, serial collisions and name collisions between master and fiscal.
- `MIGRATION_ORDER.md` lists the current order per connection.
- Constraint checks stay in `MigrationConstraintTest` and `scripts/check_constraint_integrity.php`.

## Platform admin frontend (2026-12-27)
- Admin app (`frontend/apps/admin`) now has platform admin login, an auth store and provider, a JWT API client, and protected routes.
- Screens: dashboard, organizations list (search, status filter, pagination), organization detail (settings, domains, tenant modules, companies, company users and company applications), and platform admins (list, create, edit).
- Company user/module API payloads now use camelCase, and the shared Zod schemas cover them.
- CORS config added for the local frontend ports.
- Verified with the backend test suite (50 tests) and admin typecheck, lint and build. Login and read endpoints were checked with curl against `https://aipt-refresh.local`.

## Central models and reference tables (2026-12-27)
- Added missing models: `GstRegistrationType`, `HsnSacCode` (file was empty), `LeaveType`, `UniqueQuantityCode`.
- `Currency` now sets `protected $connection = 'central'`. Every model in `app/Modules/CentralModule` uses the central connection.
- New central migration `2026_12_27_002000_reference_create_reference_tables.php` creates `currencies`, `countries`, `states`, `languages`, `gst_registration_types` and `hsn_sac_codes` on the central connection. They came from module migrations that used the default connection, so the central copies were missing.
- Wrong `use App\Models\...` imports now point to module models: `Language`, `GstRegistrationType`, `HsnSacCode`, `LeaveType`, `UniqueQuantityCode`.
- New test `CentralModelConnectionTest` fails if a central module model does not use the central connection or its table is missing.
- `MIGRATION_ORDER.md` lists the new migration.

## Company models moved to the Company module (2026-12-27)
- The company models now live in `App\Modules\CentralModule\v1\Company\Models`: `Company`, `PlatformCompany`, `CompanyDatabaseConnection`, `CompanyModule`, `CompanyUser`, `FiscalYearRegistry`.
- `Platform\Models\Company` and the other five files no longer exist. All imports point to the Company module.
- The old duplicate `/api/v1/companies` resource (broken and unauthenticated) is removed, together with its controller, service, request, resources, seeder and test. The Company module now only owns models and the shared `CompanyResource`/`CompanyCollection` used by other modules.
- Company CRUD stays in the platform admin API (`/api/v1/platform/admin/companies`).

## Admin API, packages and ERP screens (2026-12-27)
- New admin API routes: `POST /platform/admin/companies` (creates the tenant, owner, database and first fiscal year), `DELETE /platform/admin/companies/{id}`, `POST/PATCH .../sub-companies/{id}/fiscal-years`.
- Central data writes need the `platform.writer` middleware: only `admin` and `developer` roles may change tenants, sub-companies, fiscal years, domains, modules and platform users. `maintainer` is read-only. Central reference writes (`app_modules`, `countries`, `currencies`, `company_types`, `states`, `languages`, `gst_registration_types`, `hsn_sac_codes`, `app_module_features`) also need a platform admin or developer.
- Platform user management: admin and developer can manage users; a developer cannot assign the `admin` role or change an existing admin.
- Demo seed now provisions real PostgreSQL databases, `public` tables and two fiscal-year schemas per company (previous closed, current open).
- `TenantDatabaseManager` now sets the default connection to `tenant` on PostgreSQL, so tenant models without an explicit connection read the company database.
- New workspace packages: `frontend/packages/crm` (`@aipt/crm`) and `frontend/packages/erp` (`@aipt/erp`) with Zod models and typed clients.
- Admin app: Add tenant form on the companies page, Delete tenant button, per-company fiscal-year add/open/close/activate controls.
- Web app: new `/erp` area (overview, stock items, parties, vouchers) built on `@aipt/erp`; CRM contacts screen now uses `@aipt/crm`; nav groups for ERP, Accounting, CRM and Documents.

## Admin dashboard and CRUD (2026-12-27)
- Dashboard stats: tenants, active, suspended, provisioning, domains, sub-companies, modules, fiscal years, open fiscal years, platform users. Recent companies show the fiscal year.
- Tenant settings: `settings` (timezone, locale, invoice footer, currency) are returned in the company payload and saved with `PATCH /platform/admin/companies/{id}`. Unknown keys are dropped.
- The company payload now includes `fiscalYears` (name, schema, dates, status, active).
- New route: `DELETE /platform/admin/companies/{companyId}/sub-companies/{subCompanyId}`. Child database connections, fiscal years, module overrides and access rows are removed by cascade.
- Admin app: dashboard stat cards fixed, tenant settings form has timezone, locale and invoice footer, the company row shows its fiscal years and has a Delete button.

## Demo data (2026-12-27)
- `DemoDataSeeder` now creates three tenants with eight companies in total:
  - Northwind Traders (active, FY 2026): NE, NW, NS; 3 domains; 4 users; 1 user in all 3 companies.
  - Blue Harbor Logistics (active, FY 2026): BHF, BHW; 2 domains; 2 users.
  - Sunrise Retail (suspended, FY 2025): SRS, SRO, SRW; 3 domains; 3 users.
- Every company gets one `company_database_connections` row and two `fiscal_year_registry` rows (previous year closed, current year open).
- Seeder is safe to re-run and deletes demo companies that are no longer in the file.
- Tenant user password: `Password123!`.

## Organization naming removed (2026-12-27)
- The tenant root is now `Company` in the platform layer. `Platform\Models\Organization` became `Platform\Models\Company`.
- Admin API routes are now `/platform/admin/companies` and `/companies/{companyId}/sub-companies/...`.
- Tenant profile route is now `/api/v1/platform/company` (was `/platform/organization`).
- Dashboard keys are now `companiesTotal`, `companiesActive`, `companiesSuspended`, `companiesProvisioning`, `subCompaniesTotal`, `recentCompanies`.
- The admin app screens are `/companies` and `/companies/$companyId`.
- Removed the duplicate `CentralModule/v1/Tenant` module that registered the old platform routes a second time.
- Remaining legacy names: database columns `organization_id`, the `OrganizationResource` class, the `X-Organization-Id` header alias, and some shared TypeScript type names. The column rename needs its own migration.

## Platform users and tenant users (2026-12-27)
- Platform users are the SaaS staff. They live in the central `platform_admins` table and use the `platform` JWT guard.
- Roles: `admin`, `developer`, `maintainer`. Only `admin` can create or change platform users. A user cannot change their own role or deactivate themselves.
- Tenant users are the customers. They live in the central `users` table with `organization_id` and use the `jwt` guard. They are the only users that company access grants can reference.
- Admin UI now says "Platform users" and shows a role badge. Non-admin platform users see the list but cannot edit it.
- Demo platform users: `admin@platform.local` (admin), `developer@platform.local` (developer), `ops@platform.local` (maintainer). Local password `Password123!`.

## Demo data and fresh install (2026-12-27)
- `php artisan migrate:fresh --seed` now rebuilds the central database and loads:
  - platform admins: `admin@platform.local` and `ops@platform.local` (local demo password `Password123!`),
  - tenants: Northwind Traders (active, 2 companies, 2 user access grants, ERP override off for one company), Blue Harbor Logistics (active, ERP documents off), Sunrise Retail (suspended).
- Added `DemoDataSeeder` and made `PlatformAdminSeeder` usable without env values.
- Organization tenant users now come from the central `users` table, the same table used by JWT auth and company access grants.
- Added migration `000900_company_allow_platform_statuses` to allow `suspended` and `provisioning` tenant statuses.

## Outstanding technical debt
- Reference module migrations are split into master/fiscal directories but not all ported modules have been exercised with integration tests.
- Provisioning of a real PostgreSQL tenant database/schema must be run with `tenant:migrate` after creating the database.
- Some reference modules are generic CRUD scaffolds and need domain-specific business rules later.

## Base model connection resolution (2026-12-27)
- Added `App\Support\BaseModel`, `CentralBaseModel`, `TenantBaseModel`, `TenantTransactionBaseModel`.
- `BaseModel::getConnectionName()` returns the explicit `$connection` value or falls back to tenant.
- All 105 module models now extend the correct base class; `StockItem` now extends `TenantBaseModel`.
- Central reference models and migrations use the central connection.
- `VoucherConfigFlowTest` setUp now migrates master tables with `--database => tenant`; its `assertDatabaseHas` now targets the tenant connection.
- Test suite: 55 passed, 760 assertions. Pint passed on changed files.

## Tenant-root column rename (2026-12-27)
- Renamed conflicting tenant-root columns from `organization_id` to `tenant_id` in association tables (`company_users`, `company_modules`, `company_database_connections`, `fiscal_year_registry`) and in CRM/ERP/Accounting/Document tenant tables. Sub-company and link columns remain `company_id`. Root-only tables keep `company_id`.
- `tenant_domains` now uses `tenant_id` for the tenant root and keeps `company_id` for the optional sub-company. `Company::domains()` and `ResolveTenant` were updated.
- Services and tests were updated for the new root scoping columns. Unique constraints on association tables now include the sub-company where needed (`company_users`: tenant_id, company_id, user_id).
- Test suite: 55 passed, 760 assertions. Pint, frontend build, oxlint, and `tsc -b` passed.

## Module activation simplified to company level (2026-12-27)
- Removed tenant-level module flags from runtime logic; `CompanyModule` is now the only module activation store.
- `EnsureModuleEnabled`, `CompanyApplicationService`, `PlatformAdminService`, and `TenantProvisioner` now use `CompanyModule`.
- Tests updated to the company-level model.
- Test suite: 55 passed, 755 assertions. Pint passed.
