<?php

namespace App\Services;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyDatabaseConnection;
use App\Modules\CentralModule\v1\Company\Models\FiscalYearRegistry;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Services\CompanyAccessService;
use App\Modules\TenantModules\v1\FiscalYear\Models\FiscalYear;
use App\Modules\TenantModules\v1\UserFiscalYear\Models\UserFiscalYear;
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

    public function __construct()
    {
        $this->captureOriginalConfig();
    }

    public function configure(Company $organization, Request $request, ?string $fiscalYearId = null): TenantContext
    {
        $user = $request->user();

        $context = $this->configureFor(
            organization: $organization,
            companyId: $request->header('X-Company-Id') ?: null,
            fiscalYearId: $fiscalYearId,
            userId: (string) ($user?->getKey() ?? $request->header('X-User-Id', '')),
            role: (string) ($user?->role ?? 'admin'),
        );

        $request->attributes->set('tenant', $organization);
        $request->attributes->set('tenant_schema', $context->schema);

        return $context;
    }

    public function configureFor(
        Company $organization,
        ?string $companyId = null,
        ?string $fiscalYearId = null,
        string $userId = '',
        string $role = 'admin',
    ): TenantContext {
        $this->captureOriginalConfig();

        $company = $this->resolveCompany($organization, $companyId, $userId);
        $databaseConnection = $company
            ? CompanyDatabaseConnection::query()->where('company_id', $company->id)->where('is_active', true)->first()
            : null;

        $database = $databaseConnection?->database_name
            ?: ($organization->tenant_database ?: 'tenant_'.$organization->slug);

        if (! $company && $fiscalYearId) {
            abort(403, 'Company is required to select a fiscal year.');
        }

        // Start in the public schema so tenant metadata (including the user's
        // selected fiscal year) can be read before choosing a fiscal schema.
        $this->applyConnection($database, 'public', $databaseConnection);

        $registry = null;
        $resolvedFiscalYearId = $fiscalYearId ?: null;

        if ($company) {
            if (! $fiscalYearId) {
                $resolvedFiscalYearId = $this->findUserFiscalYearId($userId, (string) $company->id);
            }

            if ($resolvedFiscalYearId) {
                $registry = $this->findRegistry($company->id, $resolvedFiscalYearId);

                if (! $registry) {
                    $legacy = $this->findLegacyFiscalYear($database, $company, $resolvedFiscalYearId);

                    if ($legacy) {
                        $registry = new FiscalYearRegistry([
                            'company_id' => $company->id,
                            'fiscal_year_id' => $resolvedFiscalYearId,
                            'schema_name' => 'fy_'.str_replace('-', '_', $resolvedFiscalYearId),
                        ]);
                        $registry->id = null;
                    } elseif ($fiscalYearId) {
                        abort(403, 'Fiscal year is not accessible for this tenant.');
                    } else {
                        $resolvedFiscalYearId = null;
                    }
                }
            }

            if (! $registry) {
                $registry = FiscalYearRegistry::query()
                    ->where('company_id', $company->id)
                    ->where('is_active', true)
                    ->orderByRaw("CASE WHEN status = 'open' THEN 0 ELSE 1 END")
                    ->orderByDesc('start_date')
                    ->first();

                $resolvedFiscalYearId = $registry?->fiscal_year_id;
            }
        }

        $schema = $registry?->schema_name ?: 'public';
        $this->assertValidSchema($schema);

        $this->applyConnection($database, $schema, $databaseConnection);

        TenantStorage::configure((string) $organization->id);

        $context = new TenantContext(
            tenantId: (string) $organization->id,
            companyId: $company?->id ? (string) $company->id : null,
            userId: $userId,
            role: $role,
            fiscalYearId: $resolvedFiscalYearId ?: null,
            companyDatabaseId: $databaseConnection?->id ? (string) $databaseConnection->id : null,
            database: $database,
            schema: $schema,
            connection: 'tenant',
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
        Company $organization,
        ?string $companyId,
        ?string $fiscalYearId,
        callable $callback,
        string $userId = '',
        string $role = 'admin',
    ): mixed {
        try {
            $context = $this->configureFor($organization, $companyId, $fiscalYearId, $userId, $role);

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

        if (config('database.connections.tenant.driver') === 'pgsql') {
            Config::set('database.connections.tenant.search_path', $schema.', public');
            DB::purge('tenant');
        }
    }

    public function reset(): void
    {
        if (config('database.connections.tenant.driver') === 'pgsql') {
            if ($this->hasOriginalConfig) {
                Config::set('database.connections.tenant', $this->originalTenantConfig);
            } else {
                Config::set('database.connections.tenant.search_path', 'public');
            }

            DB::purge('tenant');
        }

        if ($this->hasOriginalConfig) {
            Config::set('database.default', $this->originalDefaultConnection);
        }

        $this->current = null;
        app()->forgetInstance(TenantContext::class);
        TenantStorage::reset();
    }

    private function captureOriginalConfig(): void
    {
        if ($this->hasOriginalConfig) {
            return;
        }

        $this->originalTenantConfig = (array) config('database.connections.tenant');
        $this->originalDefaultConnection = (string) config('database.default');
        $this->hasOriginalConfig = true;
    }

    private function resolveCompany(Company $organization, ?string $companyId, string $userId = ''): ?PlatformCompany
    {
        return app(CompanyAccessService::class)
            ->resolveCompany($organization, $companyId, $userId);
    }

    private function applyConnection(string $database, string $schema, ?CompanyDatabaseConnection $connection): void
    {
        $this->assertValidDatabase($database);

        $driver = config('database.connections.tenant.driver');

        if ($driver === 'pgsql') {
            $config = (array) config('database.connections.tenant');

            $config['database'] = $database;
            $config['search_path'] = $schema.', public';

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

            Config::set('database.connections.tenant', $config);
            DB::purge('tenant');

            $this->ensureSchemaExists($schema);

            // Configure the separate CRM schema connection (same database).
            $crmConfig = (array) config('database.connections.crm');
            $crmConfig['database'] = $database;
            $crmConfig['search_path'] = 'crm, public';
            if ($connection?->host) {
                $crmConfig['host'] = $connection->host;
            }
            if ($connection?->port) {
                $crmConfig['port'] = $connection->port;
            }
            if ($connection?->username) {
                $crmConfig['username'] = $connection->username;
            }
            if ($connection?->password !== null && $connection->password !== '') {
                $crmConfig['password'] = $connection->password;
            }
            Config::set('database.connections.crm', $crmConfig);
            DB::purge('crm');
            try {
                DB::connection('tenant')->statement('CREATE SCHEMA IF NOT EXISTS "crm"');
            } catch (\Throwable $e) {
            }

            // Tenant models without an explicit connection use the tenant database.
            Config::set('database.default', 'tenant');

            return;
        }

        if ($driver === 'sqlite') {
            $current = (string) config('database.connections.tenant.database', ':memory:');

            if ($current !== ':memory:' && $database !== ':memory:') {
                $path = storage_path('app/tenants/'.$database.'.sqlite');

                if ($current !== $path) {
                    Config::set('database.connections.tenant.database', $path);
                    DB::purge('tenant');
                }
                Config::set('database.connections.crm.database', $path);
                DB::purge('crm');
            }
        }

        Config::set('database.default', 'tenant');
    }

    private function findRegistry(string $companyId, string $fiscalYearId): ?FiscalYearRegistry
    {
        return FiscalYearRegistry::query()
            ->where('company_id', $companyId)
            ->where(function ($query) use ($fiscalYearId) {
                $query->where('fiscal_year_id', $fiscalYearId)->orWhere('id', $fiscalYearId);
            })
            ->first();
    }

    private function findUserFiscalYearId(string $userId, string $companyId): ?string
    {
        if ($userId === '' || ! Schema::connection('tenant')->hasTable('user_fiscal_years')) {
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

    private function findLegacyFiscalYear(string $database, PlatformCompany $company, string $fiscalYearId): ?object
    {
        try {
            $connection = DB::connection('tenant');
            $connection->getPdo();

            if (! Schema::connection('tenant')->hasTable('fiscal_years')) {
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
            $tenantDb = DB::connection('tenant');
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
