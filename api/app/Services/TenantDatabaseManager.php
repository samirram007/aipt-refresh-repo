<?php

namespace App\Services;

use App\Modules\BaseModules\v1\FiscalYear\Models\FiscalYear;
use App\Modules\BaseModules\v1\UserFiscalYear\Models\UserFiscalYear;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Services\CompanyAccessService;
use App\Support\TenantContext;
use App\Support\TenantStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * Selects the company database and the fiscal-year schema for the trusted
 * tenant/company context. Every request and job configures this explicitly.
 */
class TenantDatabaseManager
{
    private bool $hasOriginalConfig = false;

    /** @var array<string, mixed> */
    private array $originalTenantConfig = [];

    private string $originalDefaultConnection = 'central';

    private string $originalTimezone = 'UTC';

    private string $originalAppTimezone = 'UTC';

    private string $currentTimezone = 'Asia/Kolkata';

    public function __construct()
    {
        $this->captureOriginalConfig();
    }

    public function configure(Company $tenant, Request $request, ?string $fiscalYearId = null): TenantContext
    {
        $user = $request->user();

        $context = $this->configureFor(
            tenant: $tenant,
            companyId: $request->header('X-Company-Id') ?: null,
            fiscalYearId: $fiscalYearId,
            userId: (string) ($user?->getKey() ?? $request->header('X-User-Id', '')),
            role: (string) ($user?->role ?? 'admin'),
        );

        $request->attributes->set('tenant', $tenant);
        $request->attributes->set('tenant_schema', $context->schema);

        return $context;
    }

    public function configureFor(
        Company $tenant,
        ?string $companyId = null,
        ?string $fiscalYearId = null,
        string $userId = '',
        string $role = 'admin',
    ): TenantContext {
        $this->captureOriginalConfig();

        $company = $this->resolveCompany($tenant, $companyId, $userId);
        $databaseConnection = $company;

        $this->currentTimezone = ($company ?? $tenant)->resolvedTimezone();
        $this->applyTimezone($this->currentTimezone);

        $database = $databaseConnection?->database_name
            ?: ($tenant->database_name ?: 'tenant_'.$tenant->slug);

        if (! $company && $fiscalYearId) {
            abort(403, 'Company is required to select a fiscal year.');
        }

        // Start in the public schema so tenant metadata (including the user's
        // selected fiscal year) can be read before choosing a fiscal schema.
        $this->applyConnection($database, 'public', $databaseConnection);

        $fiscalYear = null;
        $resolvedFiscalYearId = $fiscalYearId ?: null;

        if ($company) {
            if (! $fiscalYearId) {
                $resolvedFiscalYearId = $this->findUserFiscalYearId($userId, (string) $company->id);
            }

            if ($resolvedFiscalYearId) {
                $fiscalYear = $this->findCompanyFiscalYear((string) $company->id, $resolvedFiscalYearId);

                if (! $fiscalYear) {
                    if ($fiscalYearId) {
                        abort(403, 'Fiscal year is not accessible for this tenant.');
                    }

                    $resolvedFiscalYearId = null;
                }
            }

            if (! $fiscalYear) {
                $fiscalYear = $this->findCompanyFiscalYear((string) $company->id);
                $resolvedFiscalYearId = $fiscalYear?->id ? (string) $fiscalYear->id : null;
            }
        }

        $schema = $fiscalYear?->schema_name ?: 'public';
        $this->assertValidSchema($schema);

        $this->applyConnection($database, $schema, $databaseConnection);

        TenantStorage::configure((string) $tenant->id);

        $context = new TenantContext(
            tenantId: (string) $tenant->id,
            companyId: $company?->id ? (string) $company->id : null,
            userId: $userId,
            role: $role,
            fiscalYearId: $resolvedFiscalYearId ?: null,
            companyDatabaseId: $company?->id ? (string) $company->id : null,
            database: $database,
            schema: $schema,
            connection: 'company',
        );

        $this->current = $context;
        app()->instance(TenantContext::class, $context);

        return $context;
    }

    /**
     * Run a callback inside an explicit tenant context and always restore the
     * previous connection state afterwards.
     *
     * @template T
     *
     * @param  callable(TenantContext): T  $callback
     * @return T
     */
    public function runInContext(
        Company $tenant,
        ?string $companyId,
        ?string $fiscalYearId,
        callable $callback,
        string $userId = '',
        string $role = 'admin',
    ): mixed {
        try {
            $context = $this->configureFor($tenant, $companyId, $fiscalYearId, $userId, $role);

            return $callback($context);
        } finally {
            $this->reset();
        }
    }

    public function current(): ?TenantContext
    {
        return $this->current;
    }

    public function switchSchema(string $schema): void
    {
        $this->assertValidSchema($schema);

        if (config('database.connections.company.driver') === 'pgsql') {
            Config::set('database.connections.company.search_path', $schema.', public');
            DB::purge('company');
        }
    }

    public function reset(): void
    {
        if (config('database.connections.company.driver') === 'pgsql') {
            if ($this->hasOriginalConfig) {
                Config::set('database.connections.company', $this->originalTenantConfig);
            } else {
                Config::set('database.connections.company.search_path', 'public');
            }

            DB::purge('company');
        }

        if ($this->hasOriginalConfig) {
            Config::set('database.default', $this->originalDefaultConnection);
            Config::set('app.timezone', $this->originalAppTimezone);
            date_default_timezone_set($this->originalTimezone);
        }

        $this->currentTimezone = 'Asia/Kolkata';
        $this->current = null;
        app()->forgetInstance(TenantContext::class);
        TenantStorage::reset();
    }

    private function captureOriginalConfig(): void
    {
        if ($this->hasOriginalConfig) {
            return;
        }

        $this->originalTenantConfig = (array) config('database.connections.company');
        $this->originalDefaultConnection = (string) config('database.default');
        $this->originalTimezone = date_default_timezone_get();
        $this->originalAppTimezone = (string) config('app.timezone', $this->originalTimezone);
        $this->hasOriginalConfig = true;
    }

    private function applyTimezone(string $timezone): void
    {
        if (! in_array($timezone, timezone_identifiers_list(), true)) {
            $timezone = 'Asia/Kolkata';
        }

        date_default_timezone_set($timezone);
        Config::set('app.timezone', $timezone);
    }

    private function resolveCompany(Company $tenant, ?string $companyId, string $userId = ''): ?Company
    {
        return app(CompanyAccessService::class)
            ->resolveCompany($tenant, $companyId, $userId);
    }

    public function configureConnection(string $database, string $schema, ?Company $connection = null): void
    {
        $this->applyConnection($database, $schema, $connection);
    }

    private function applyConnection(string $database, string $schema, ?Company $connection): void
    {
        $this->assertValidDatabase($database);

        $driver = config('database.connections.company.driver');

        if ($driver === 'pgsql') {
            $config = (array) config('database.connections.company');

            $config['database'] = $database;
            $config['search_path'] = $schema.', public';
            $config['timezone'] = $this->currentTimezone;

            if ($connection?->host) {
                $config['host'] = $connection->host;
            }

            if ($connection?->port) {
                $config['port'] = $connection->port;
            }

            if ($connection?->username) {
                $config['username'] = $connection->username;
            }

            if ($connection?->password !== null && $connection->password !== '') {
                $config['password'] = $connection->password;
            }

            Config::set('database.connections.company', $config);
            DB::purge('company');

            $this->ensureSchemaExists($schema);

            // Tenant models without an explicit connection use the tenant database.
            Config::set('database.default', 'company');

            return;
        }

        if ($driver === 'sqlite') {
            $current = (string) config('database.connections.company.database', ':memory:');

            if ($current !== ':memory:' && $database !== ':memory:') {
                $path = storage_path('app/tenants/'.$database.'.sqlite');

                if ($current !== $path) {
                    Config::set('database.connections.company.database', $path);
                    DB::purge('company');
                }
            }
        }

        Config::set('database.default', 'company');
    }

    private function findCompanyFiscalYear(string $companyId, ?string $fiscalYearId = null): ?object
    {
        if (! Schema::connection('company')->hasTable('fiscal_years')) {
            return null;
        }

        $query = DB::connection('company')
            ->table('fiscal_years')
            ->where('company_id', $companyId);

        if ($fiscalYearId !== null && $fiscalYearId !== '') {
            $query->where('id', $fiscalYearId);
        }

        return $query
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderByDesc('start_date')
            ->first();
    }

    private function findUserFiscalYearId(string $userId, string $companyId): ?string
    {
        if ($userId === '') {
            return null;
        }

        try {
            /** @var UserFiscalYear|null $selection */
            $selection = UserFiscalYear::query()
                ->where('user_id', $userId)
                ->with('fiscal_year')
                ->first();

            $fiscalYear = $selection?->fiscal_year;

            if ($fiscalYear instanceof FiscalYear && (string) $fiscalYear->company_id === $companyId) {
                return (string) $fiscalYear->getKey();
            }

            return null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function findLegacyFiscalYear(string $database, Company $company, string $fiscalYearId): ?object
    {
        try {
            $connection = DB::connection('company');
            $connection->getPdo();

            if (! Schema::connection('company')->hasTable('fiscal_years')) {
                return null;
            }

            $fiscalYear = $connection->table('fiscal_years')
                ->where('company_id', $company->id)
                ->where('id', $fiscalYearId)
                ->first();

            return $fiscalYear ?: null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function ensureSchemaExists(string $schemaName): void
    {
        if ($schemaName === 'public') {
            return;
        }

        try {
            $tenantDb = DB::connection('company');
            $exists = $tenantDb->select(
                'SELECT schema_name FROM information_schema.schemata WHERE schema_name = ?',
                [$schemaName],
            );

            if (empty($exists)) {
                $tenantDb->statement('CREATE SCHEMA IF NOT EXISTS "'.$schemaName.'"');
            }
        } catch (\Throwable) {
            // The tenant database must be provisioned before it can be queried.
        }
    }

    private function assertValidSchema(string $schema): void
    {
        if (! preg_match('/^[a-z][a-z0-9_]{0,62}$/', $schema)) {
            throw new RuntimeException('Invalid PostgreSQL schema name.');
        }
    }

    private function assertValidDatabase(string $database): void
    {
        if (! preg_match('/^[A-Za-z0-9_][A-Za-z0-9_-]{0,62}$/', $database)) {
            throw new RuntimeException('Invalid PostgreSQL database name.');
        }
    }

    private ?TenantContext $current = null;
}
