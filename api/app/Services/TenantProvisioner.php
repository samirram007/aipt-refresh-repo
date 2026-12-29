<?php

namespace App\Services;

use App\Enums\ActiveInactive;
use App\Modules\BaseModules\v1\AccountGroup\Database\Seeders\AccountGroupSeeder;
use App\Modules\BaseModules\v1\AccountLedger\Database\Seeders\AccountLedgerSeeder;
use App\Modules\BaseModules\v1\AccountNature\Database\Seeders\AccountNatureSeeder;
use App\Modules\BaseModules\v1\FiscalYear\Models\FiscalYear;
use App\Modules\BaseModules\v1\Role\Database\Seeders\RoleSeeder;
use App\Modules\BaseModules\v1\StockCategory\Database\Seeders\StockCategorySeeder;
use App\Modules\BaseModules\v1\StockGroup\Database\Seeders\StockGroupSeeder;
use App\Modules\BaseModules\v1\StockItem\Database\Seeders\StockItemSeeder;
use App\Modules\BaseModules\v1\StockUnit\Database\Seeders\StockUnitSeeder;
use App\Modules\BaseModules\v1\StorageUnit\Database\Seeders\StorageUnitSeeder;
use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\BaseModules\v1\VoucherCategory\Database\Seeders\VoucherCategorySeeder;
use App\Modules\BaseModules\v1\VoucherClassification\Database\Seeders\VoucherClassificationSeeder;
use App\Modules\BaseModules\v1\VoucherType\Database\Seeders\VoucherTypeSeeder;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyDatabaseConnection;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Company\Models\FiscalYearRegistry;
use App\Modules\CentralModule\v1\Currency\Models\Currency;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Creates and prepares the dedicated company database, fiscal-year schema,
 * domain and default records for a tenant.
 */
class TenantProvisioner
{
    public function __construct(private TenantSchemaManager $schemas) {}

    public function databaseNameFor(string $slug): string
    {
        $prefix = (string) config('platform.tenant_database_prefix', 'tenant_');
        $normalized = Str::lower(Str::slug($slug, '_'));
        $name = $prefix.($normalized !== '' ? $normalized : Str::lower(Str::random(8)));

        return substr($name, 0, 63);
    }

    public function companyDatabaseNameFor(Company $tenant, Company $company): string
    {
        $prefix = (string) config('platform.company_database_prefix', 'company_');
        $normalized = Str::lower(Str::slug($tenant->slug.'_'.$company->code, '_'));
        $base = substr($prefix.($normalized !== '' ? $normalized : Str::lower(Str::random(8))), 0, 55);
        $candidate = $base;
        $counter = 1;

        while (CompanyDatabaseConnection::query()->where('database_name', $candidate)->exists()) {
            $counter++;
            $candidate = $base.'_'.$counter;
        }

        return $candidate;
    }

    public function defaultDomainFor(string $slug): string
    {
        $baseDomain = Str::lower((string) config('platform.domain', 'localhost'));

        return Str::lower($slug).'.'.$baseDomain;
    }

    /**
     * @param  array<string, mixed>  $options
     * @return array{tenant: Tenant, company: Company, domain: string, database: string, domainUrl: string, connection: CompanyDatabaseConnection, fiscalYear: FiscalYearRegistry}
     */
    public function provision(Company $tenant, User $owner, array $options = []): array
    {
        $database = $tenant->tenant_database ?: $this->databaseNameFor($tenant->slug);
        $fiscalYear = (int) ($options['fiscalYear'] ?? $tenant->fiscal_year ?? date('Y'));
        $customDomain = isset($options['domain']) && $options['domain'] !== ''
            ? Str::lower((string) $options['domain'])
            : null;
        $domainName = $customDomain ?: $this->defaultDomainFor($tenant->slug);

        $this->createTenantDatabase($database);
        $this->configureTenantConnection($database);
        $this->runMigrations('master');
        $this->configureTenantConnection($database);

        (new AccountNatureSeeder)->run();
        (new AccountGroupSeeder)->run();
        (new AccountLedgerSeeder)->run();
        (new RoleSeeder)->run();
        (new StockCategorySeeder)->run();
        (new StockGroupSeeder)->run();
        (new StockUnitSeeder)->run();
        (new StorageUnitSeeder)->run();
        (new StockItemSeeder)->run();
        (new VoucherCategorySeeder)->run();
        (new VoucherTypeSeeder)->run();
        (new VoucherClassificationSeeder)->run();

        $this->syncTenants($tenant->id);

        $companyCode = $this->companyCodeFor($tenant->slug);
        $company = Company::query()->firstOrCreate(
            [
                'tenant_id' => $tenant->id,
                'code' => $companyCode,
            ],
            [
                'name' => $tenant->name,
                'slug' => Str::slug($tenant->slug.'-'.$companyCode),
                'schema_name' => Str::lower($companyCode),
                'subdomain' => Str::lower($companyCode),
                'currency_id' => Currency::query()->where('code', 'USD')->value('id'),
                'status' => 'active',
            ],
        );

        $connection = CompanyDatabaseConnection::query()->updateOrCreate(
            ['company_id' => $company->id],
            [
                'tenant_id' => $tenant->id,
                'connection_name' => 'company_'.$company->id,
                'database_name' => $database,
                'schema_name' => 'public',
                'is_primary' => true,
                'is_active' => true,
                'last_verified_at' => now(),
            ],
        );

        $fiscal = $this->createDefaultFiscalYear($company, $fiscalYear);
        $registry = $this->createFiscalYearSchema($tenant, $company, $connection, [
            'id' => $fiscal['id'],
            'name' => 'FY '.$fiscalYear,
            'start_date' => $fiscal['start_date'],
            'end_date' => $fiscal['end_date'],
        ], $fiscal['schema']);

        $this->configureTenantConnection($database);

        $domain = $domainName;

        foreach ((array) config('platform.default_modules', []) as $module) {
            CompanyModule::query()->firstOrCreate(
                ['company_id' => $company->id, 'module' => $module],
                [
                    'is_enabled' => true,
                ],
            );
        }

        $tenant->forceFill([
            'subdomain' => Str::lower($tenant->slug),
            'tenant_database' => $database,
            'schema_name' => 'public',
            'fiscal_year' => $fiscalYear,
            'status' => 'active',
        ])->save();

        return [
            'tenant' => $tenant->refresh(),
            'company' => $company,
            'domain' => $domain,
            'database' => $database,
            'domainUrl' => $this->domainUrl($domainName),
            'connection' => $connection,
            'fiscalYear' => $registry,
        ];
    }

    /**
     * Provision an isolated PostgreSQL database and fiscal-year schema for an
     * additional company inside an existing tenant.
     */
    public function provisionCompany(
        Company $tenant,
        Company $company,
        ?int $year = null,
        ?string $startDate = null,
        ?string $endDate = null,
        ?User $ownerUser = null,
        string $timezone = 'Asia/Kolkata',
    ): CompanyDatabaseConnection {
        $existing = CompanyDatabaseConnection::query()->where('company_id', $company->id)->first();

        if ($existing) {
            return $existing;
        }

        $previousTenantConfig = (array) config('database.connections.tenant');
        $previousDefault = (string) config('database.default');
        $driver = (string) config('database.connections.tenant.driver');

        try {
            $database = $this->companyDatabaseNameFor($tenant, $company);
            $resolvedYear = $year ?? (int) ($tenant->fiscal_year ?: date('Y', strtotime($startDate ?: 'now')));
            $resolvedStart = $startDate ?: sprintf('%04d-01-01', $resolvedYear);
            $resolvedEnd = $endDate ?: sprintf('%04d-12-31', $resolvedYear);

            $this->createTenantDatabase($database);
            $this->configureTenantConnection($database);
            $this->runMigrations('master');
            $this->configureTenantConnection($database);

            if (DB::connection('tenant')->table('account_natures')->count() === 0) {
                (new AccountNatureSeeder)->run();
                (new AccountGroupSeeder)->run();
                (new AccountLedgerSeeder)->run();
                (new RoleSeeder)->run();
                (new StockCategorySeeder)->run();
                (new StockGroupSeeder)->run();
                (new StockUnitSeeder)->run();
                (new StorageUnitSeeder)->run();
                (new StockItemSeeder)->run();
                (new VoucherCategorySeeder)->run();
                (new VoucherTypeSeeder)->run();
                (new VoucherClassificationSeeder)->run();
            }

            $connection = CompanyDatabaseConnection::query()->create([
                'tenant_id' => $tenant->id,
                'company_id' => $company->id,
                'connection_name' => 'company_'.$company->id,
                'database_name' => $database,
                'schema_name' => 'public',
                'is_primary' => false,
                'is_active' => true,
                'last_verified_at' => now(),
            ]);

            $fiscal = $this->createDefaultFiscalYear($company, $resolvedYear, $resolvedStart, $resolvedEnd, $timezone);
            $registry = $this->createFiscalYearSchema($tenant, $company, $connection, [
                'id' => $fiscal['id'],
                'name' => 'FY '.$resolvedYear,
                'start_date' => $fiscal['start_date'],
                'end_date' => $fiscal['end_date'],
            ], $fiscal['schema']);

            $this->configureTenantConnection($database);

            if ($ownerUser !== null) {
                $this->syncTenantAdmin($ownerUser, $company->id, $registry->fiscal_year_id, $resolvedStart, $resolvedEnd);
            }

            return $connection->fresh();
        } finally {
            if ($driver === 'pgsql') {
                Config::set('database.connections.tenant', $previousTenantConfig);
                DB::purge('tenant');
            }

            Config::set('database.default', $previousDefault);
        }
    }

    /**
     * Create the schema and registry row for one more fiscal year of a company
     * that already has a database connection. Safe to call again for the same year.
     */
    public function provisionFiscalYear(
        Company $tenant,
        Company $company,
        int $year,
        string $status = 'open',
        bool $isActive = true,
        ?string $startDate = null,
        ?string $endDate = null,
    ): FiscalYearRegistry {

        $existing = FiscalYearRegistry::query()
            ->where('name', 'FY '.$year)
            ->first();

        $connection = CompanyDatabaseConnection::query()->where('company_id', $company->id)->first();

        if ($existing) {
            if ($connection) {
                $this->repairFiscalYear($company, $connection, $existing, $year);
            }

            $existing->forceFill(['status' => $status, 'is_active' => $isActive])->save();

            return $existing->fresh();
        }

        if (! $connection) {
            throw new RuntimeException('Company database connection not found. Provision the company first.');
        }

        $previousTenantConfig = (array) config('database.connections.tenant');
        $previousDefault = (string) config('database.default');
        $driver = (string) config('database.connections.tenant.driver');

        try {
            $this->configureTenantConnection($connection->database_name);

            $fiscal = $this->createDefaultFiscalYear($company, $year, $startDate, $endDate);
            $registry = $this->createFiscalYearSchema($tenant, $company, $connection, [
                'id' => $fiscal['id'],
                'name' => 'FY '.$year,
                'start_date' => $fiscal['start_date'],
                'end_date' => $fiscal['end_date'],
            ], $fiscal['schema']);

            $registry->forceFill(['status' => $status, 'is_active' => $isActive])->save();

            return $registry->fresh();
        } finally {
            if ($driver === 'pgsql') {
                Config::set('database.connections.tenant', $previousTenantConfig);
                DB::purge('tenant');
            }

            Config::set('database.default', $previousDefault);
        }
    }

    /**
     * Make sure the schema and the tenant `fiscal_years` row exist for a
     * registry row that was written without them.
     */
    private function repairFiscalYear(
        Company $company,
        CompanyDatabaseConnection $connection,
        FiscalYearRegistry $registry,
        int $year,
    ): void {
        $previousTenantConfig = (array) config('database.connections.tenant');
        $previousDefault = (string) config('database.default');
        $driver = (string) config('database.connections.tenant.driver');

        try {
            $this->configureTenantConnection($connection->database_name);

            if ($driver === 'pgsql') {
                $present = DB::connection('tenant')->selectOne(
                    'select 1 as present from pg_namespace where nspname = ?',
                    [$registry->schema_name],
                );

                if (! $present) {
                    $this->schemas->createSchemaAndMigrate($registry->schema_name);
                }
            }

            if (Schema::connection('tenant')->hasTable('fiscal_years')) {
                $hasYear = DB::connection('tenant')->table('fiscal_years')
                    ->where('company_id', $company->id)
                    ->where('name', 'FY '.$year)
                    ->exists();

                if (! $hasYear) {
                    DB::connection('tenant')->table('fiscal_years')->insert([
                        'id' => (string) Str::uuid7(),
                        'company_id' => $company->id,
                        'name' => 'FY '.$year,
                        'start_date' => sprintf('%04d-01-01', $year),
                        'end_date' => sprintf('%04d-12-31', $year),
                        'assessment_year' => null,
                        'status' => ActiveInactive::Active->value,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        } finally {
            if ($driver === 'pgsql') {
                Config::set('database.connections.tenant', $previousTenantConfig);
                DB::purge('tenant');
            }

            Config::set('database.default', $previousDefault);
        }
    }

    public function deprovision(Tenant $tenant): void
    {
        $connections = CompanyDatabaseConnection::query()->where('tenant_id', $tenant->id)->get();
        $databases = $connections->pluck('database_name')->filter()->unique()->values();

        if ($tenant->tenant_database) {
            $databases->push($tenant->tenant_database);
        }

        FiscalYearRegistry::query()->where('tenant_id', $tenant->id)->delete();
        CompanyDatabaseConnection::query()->where('tenant_id', $tenant->id)->delete();
        $companyIds = Company::query()->where('tenant_id', $tenant->id)->pluck('id');
        CompanyModule::query()->whereIn('company_id', $companyIds)->delete();
        Company::query()->where('tenant_id', $tenant->id)->delete();

        $driver = (string) config('database.connections.tenant.driver');

        if ($driver === 'pgsql') {
            DB::purge('tenant');
        }

        foreach ($databases->unique() as $database) {
            try {

                if ($driver === 'pgsql') {
                    if (! preg_match('/^[A-Za-z0-9_][A-Za-z0-9_-]{0,62}$/', $database)) {
                        continue;
                    }

                    $quoted = '"'.str_replace('"', '""', $database).'"';
                    DB::connection('central')->statement("DROP DATABASE IF EXISTS {$quoted} WITH (FORCE)");
                } elseif ($driver === 'sqlite' && config('database.connections.tenant.database') !== ':memory:') {
                    $path = $this->sqlitePathFor($database);

                    if (File::exists($path)) {
                        File::delete($path);
                    }
                }
            } catch (\Throwable) {
                // Best-effort cleanup. The original provisioning error is reported to the caller.
            }
        }

        $storagePath = storage_path('app/tenants/'.$tenant->id);

        if (File::isDirectory($storagePath)) {
            File::deleteDirectory($storagePath);
        }
    }

    public function domainUrl(string $domain): string
    {
        $scheme = (string) config('platform.scheme', 'http');

        return rtrim($scheme, '://').'://'.$domain;
    }

    private function syncTenants(string $tenantId): void
    {
        $tenant = DB::connection('tenant');
        $fiscalYear = FiscalYear::query()->first();

        $tenantModel = Company::query()->find($tenantId);
        $domain = $tenantModel?->subdomain;

        foreach (User::query()->where('domain', $domain)->get() as $centralUser) {
            $existing = $tenant->table('users')->where('email', $centralUser->email)->first();

            if ($existing) {
                $userId = $existing->id;
            } else {
                $userId = (string) Str::uuid();
                $tenant->table('users')->insert([
                    'id' => $userId,
                    'name' => $centralUser->name,
                    'username' => Str::before($centralUser->email, '@'),
                    'user_type' => $centralUser->role === 'admin' ? 'admin' : 'user',
                    'email' => $centralUser->email,
                    'password' => $centralUser->password,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if ($fiscalYear && ! $tenant->table('user_fiscal_years')->where('user_id', $userId)->exists()) {
                $tenant->table('user_fiscal_years')->insert([
                    'id' => (string) Str::uuid(),
                    'user_id' => $userId,
                    'fiscal_year_id' => $fiscalYear->id,
                ]);
            }
        }
    }

    /**
     * Make the tenant owner the first admin user of the new company database
     * and assign it the opening fiscal year.
     */
    private function syncTenantAdmin(User $ownerUser, string $companyId, string $fiscalYearId, ?string $startDate = null, ?string $endDate = null): void
    {
        $userTable = DB::connection('tenant')->table('users');
        $existing = $userTable->where('email', $ownerUser->email)->first();
        $userId = $existing?->id ?? (string) Str::uuid();
        if (! $existing) {
            $userTable->insert([
                'id' => $userId,
                'name' => $ownerUser->name,
                'username' => Str::before($ownerUser->email, '@'),
                'user_type' => 'admin',
                'email' => $ownerUser->email,
                'password' => $ownerUser->password,
                'status' => 'active',
                'company_id' => $companyId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $userTable->where('id', $userId)->update(['company_id' => $companyId]);
        }
        if ($fiscalYearId && ! DB::connection('tenant')->table('user_fiscal_years')->where('user_id', $userId)->where('fiscal_year_id', $fiscalYearId)->exists()) {
            DB::connection('tenant')->table('user_fiscal_years')->insert([
                'id' => (string) Str::uuid(),
                'user_id' => $userId,
                'fiscal_year_id' => $fiscalYearId,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]);
        }
    }

    private function createTenantDatabase(string $database): void
    {
        $driver = config('database.connections.tenant.driver');

        if ($driver === 'pgsql') {
            $exists = DB::connection('central')->selectOne(
                'select 1 as present from pg_database where datname = ?',
                [$database],
            );

            if (! $exists) {
                $quoted = '"'.str_replace('"', '""', $database).'"';
                DB::connection('central')->statement("CREATE DATABASE {$quoted}");
            }

            return;
        }

        if ($driver === 'sqlite' && config('database.connections.tenant.database') !== ':memory:') {
            $path = $this->sqlitePathFor($database);
            File::ensureDirectoryExists(dirname($path));

            if (! File::exists($path)) {
                File::put($path, '');
            }
        }
    }

    private function configureTenantConnection(string $database): void
    {
        $config = config('database.connections.tenant');
        $driver = $config['driver'] ?? 'pgsql';

        if ($driver === 'sqlite') {
            if (($config['database'] ?? ':memory:') === ':memory:') {
                return;
            }

            $path = $this->sqlitePathFor($database);

            if (($config['database'] ?? null) !== $path) {
                Config::set('database.connections.tenant.database', $path);
                DB::purge('tenant');
            }

            return;
        }

        Config::set('database.connections.tenant.database', $database);
        Config::set('database.connections.tenant.search_path', 'public');
        DB::purge('tenant');
    }

    private function runMigrations(string $folder, string $connection = 'tenant'): void
    {
        $relativePath = 'database/module_migrations/'.$folder;

        if (! is_dir(base_path($relativePath))) {
            throw new RuntimeException("Tenant migration directory not found: {$relativePath}");
        }

        $exitCode = Artisan::call('migrate', [
            '--database' => $connection,
            '--path' => $relativePath,
            '--force' => true,
        ]);

        if ($exitCode !== 0) {
            throw new RuntimeException('Tenant migrations failed: '.trim(Artisan::output()));
        }
    }

    /**
     * @return array{id: string, schema: string, start_date: string, end_date: string}
     */
    private function createDefaultFiscalYear(Company $company, int $year, ?string $startDate = null, ?string $endDate = null, string $timezone = 'Asia/Kolkata'): array
    {
        $fiscalYearId = (string) Str::uuid7();
        $startDate = $startDate ?: sprintf('%04d-01-01', $year);
        $endDate = $endDate ?: sprintf('%04d-12-31', $year);
        $tenant = DB::connection('tenant');

        if (Schema::connection('tenant')->hasTable('fiscal_years')) {
            $tenant->table('fiscal_years')->insert([
                'id' => $fiscalYearId,
                'company_id' => $company->id,
                'name' => 'FY '.$year,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'assessment_year' => null,
                'status' => ActiveInactive::Active->value,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $schema = $this->schemas->uniqueSchemaName(
            $company->id,
            $this->schemas->schemaNameFor($startDate, $endDate),
        );

        return [
            'id' => $fiscalYearId,
            'schema' => $schema,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];
    }

    /**
     * @param  array{id: string, name: string, start_date: string, end_date: string}  $fiscalYear
     */
    private function createFiscalYearSchema(
        Company $tenant,
        Company $company,
        CompanyDatabaseConnection $connection,
        array $fiscalYear,
        string $schema,
    ): FiscalYearRegistry {
        $this->schemas->createSchemaAndMigrate($schema);

        $registry = FiscalYearRegistry::query()->updateOrCreate(
            [
                'company_id' => $company->id,
                'fiscal_year_id' => $fiscalYear['id'],
            ],
            [
                'tenant_id' => $tenant->id,
                'fiscal_year_id' => $fiscalYear['id'],
                'company_database_connection_id' => $connection->id,
                'name' => $fiscalYear['name'],
                'start_date' => $fiscalYear['start_date'],
                'end_date' => $fiscalYear['end_date'],
                'status' => 'open',
                'is_active' => true,
            ],
        );

        $this->configureTenantConnection($connection->database_name);
        DB::connection('tenant')->table('fiscal_years')
            ->where('id', $fiscalYear['id'])
            ->update(['schema_name' => $schema]);

        return $registry;
    }

    private function companyCodeFor(string $slug): string
    {
        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', Str::ascii($slug)) ?? '');
        $code = substr($code, 0, 20);

        return $code !== '' ? $code : 'MAIN';
    }

    private function sqlitePathFor(string $database): string
    {
        return storage_path('app/tenants/'.$database.'.sqlite');
    }
}
