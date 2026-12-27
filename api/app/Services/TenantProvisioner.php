<?php

namespace App\Services;

use App\Enums\ActiveInactive;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyDatabaseConnection;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Company\Models\FiscalYearRegistry;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Models\TenantDomain;
use App\Modules\TenantModules\v1\User\Models\User;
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

    public function companyDatabaseNameFor(Company $organization, PlatformCompany $company): string
    {
        $prefix = (string) config('platform.company_database_prefix', 'company_');
        $normalized = Str::lower(Str::slug($organization->slug.'_'.$company->code, '_'));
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
     * @return array{organization: Organization, company: PlatformCompany, domain: TenantDomain, database: string, domainUrl: string, connection: CompanyDatabaseConnection, fiscalYear: FiscalYearRegistry}
     */
    public function provision(Company $organization, User $owner, array $options = []): array
    {
        $database = $organization->tenant_database ?: $this->databaseNameFor($organization->slug);
        $fiscalYear = (int) ($options['fiscalYear'] ?? $organization->fiscal_year ?? date('Y'));
        $customDomain = isset($options['domain']) && $options['domain'] !== ''
            ? Str::lower((string) $options['domain'])
            : null;
        $domainName = $customDomain ?: $this->defaultDomainFor($organization->slug);

        $this->assertDomainAvailable($domainName, $organization->id);

        $this->createTenantDatabase($database);
        $this->configureTenantConnection($database);
        $this->runMigrations('master');
        $this->runMigrations('crm', 'tenant');
        $this->configureTenantConnection($database);

        $company = PlatformCompany::query()->firstOrCreate(
            [
                'company_id' => $organization->id,
                'code' => $this->companyCodeFor($organization->slug),
            ],
            [
                'name' => $organization->name,
                'currency' => 'USD',
                'is_active' => true,
            ],
        );

        $connection = CompanyDatabaseConnection::query()->updateOrCreate(
            ['company_id' => $company->id],
            [
                'tenant_id' => $organization->id,
                'connection_name' => 'company_'.$company->id,
                'database_name' => $database,
                'schema_name' => 'public',
                'is_primary' => true,
                'is_active' => true,
                'last_verified_at' => now(),
            ],
        );

        $fiscal = $this->createDefaultFiscalYear($organization, $company, $fiscalYear);
        $registry = $this->createFiscalYearSchema($organization, $company, $connection, [
            'id' => $fiscal['id'],
            'name' => 'FY '.$fiscalYear,
            'start_date' => $fiscal['start_date'],
            'end_date' => $fiscal['end_date'],
        ], $fiscal['schema']);

        $this->configureTenantConnection($database);

        $domain = TenantDomain::query()->create([
            'tenant_id' => $organization->id,
            'domain' => $domainName,
            'is_primary' => true,
            'status' => 'active',
            'verified_at' => now(),
        ]);

        foreach ((array) config('platform.default_modules', []) as $module) {
            CompanyModule::query()->firstOrCreate(
                ['company_id' => $company->id, 'module' => $module],
                [
                    'tenant_id' => $organization->id,
                    'is_enabled' => true,
                ],
            );
        }

        $organization->forceFill([
            'subdomain' => Str::lower($organization->slug),
            'tenant_database' => $database,
            'schema_name' => 'public',
            'fiscal_year' => $fiscalYear,
            'status' => 'active',
        ])->save();

        return [
            'organization' => $organization->refresh(),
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
    public function provisionCompany(Company $organization, PlatformCompany $company, ?int $year = null): CompanyDatabaseConnection
    {
        $existing = CompanyDatabaseConnection::query()->where('company_id', $company->id)->first();

        if ($existing) {
            return $existing;
        }

        $previousTenantConfig = (array) config('database.connections.tenant');
        $previousDefault = (string) config('database.default');
        $driver = (string) config('database.connections.tenant.driver');

        try {
            $database = $this->companyDatabaseNameFor($organization, $company);
            $fiscalYear = $year ?? (int) ($organization->fiscal_year ?: date('Y'));

            $this->createTenantDatabase($database);
            $this->configureTenantConnection($database);
            $this->runMigrations('master');
            $this->runMigrations('crm', 'tenant');
            $this->configureTenantConnection($database);

            $connection = CompanyDatabaseConnection::query()->create([
                'tenant_id' => $organization->id,
                'company_id' => $company->id,
                'connection_name' => 'company_'.$company->id,
                'database_name' => $database,
                'schema_name' => 'public',
                'is_primary' => false,
                'is_active' => true,
                'last_verified_at' => now(),
            ]);

            $fiscal = $this->createDefaultFiscalYear($organization, $company, $fiscalYear);
            $this->createFiscalYearSchema($organization, $company, $connection, [
                'id' => $fiscal['id'],
                'name' => 'FY '.$fiscalYear,
                'start_date' => $fiscal['start_date'],
                'end_date' => $fiscal['end_date'],
            ], $fiscal['schema']);

            $this->configureTenantConnection($database);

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
        Company $organization,
        PlatformCompany $company,
        int $year,
        string $status = 'open',
        bool $isActive = true,
    ): FiscalYearRegistry {
        $existing = FiscalYearRegistry::query()
            ->where('company_id', $company->id)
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

            $fiscal = $this->createDefaultFiscalYear($organization, $company, $year);
            $registry = $this->createFiscalYearSchema($organization, $company, $connection, [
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
        PlatformCompany $company,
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

    public function deprovision(Company $organization): void
    {
        $connections = CompanyDatabaseConnection::query()->where('tenant_id', $organization->id)->get();
        $databases = $connections->pluck('database_name')->filter()->unique()->values();

        if ($organization->tenant_database) {
            $databases->push($organization->tenant_database);
        }

        FiscalYearRegistry::query()->where('tenant_id', $organization->id)->delete();
        CompanyDatabaseConnection::query()->where('tenant_id', $organization->id)->delete();
        TenantDomain::query()->where('tenant_id', $organization->id)->delete();
        CompanyModule::query()->where('tenant_id', $organization->id)->delete();
        PlatformCompany::query()->where('company_id', $organization->id)->delete();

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

        $storagePath = storage_path('app/tenants/'.$organization->id);

        if (File::isDirectory($storagePath)) {
            File::deleteDirectory($storagePath);
        }
    }

    public function domainUrl(string $domain): string
    {
        $scheme = (string) config('platform.scheme', 'http');

        return rtrim($scheme, '://').'://'.$domain;
    }

    private function assertDomainAvailable(string $domain, string $organizationId): void
    {
        $taken = TenantDomain::query()
            ->where('domain', $domain)
            ->where('tenant_id', '!=', $organizationId)
            ->exists();

        if ($taken) {
            throw new RuntimeException("The domain '{$domain}' is already in use.");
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
    private function createDefaultFiscalYear(Company $organization, PlatformCompany $company, int $year): array
    {
        $fiscalYearId = (string) Str::uuid7();
        $startDate = sprintf('%04d-01-01', $year);
        $endDate = sprintf('%04d-12-31', $year);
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
        Company $organization,
        PlatformCompany $company,
        CompanyDatabaseConnection $connection,
        array $fiscalYear,
        string $schema,
    ): FiscalYearRegistry {
        $this->schemas->createSchemaAndMigrate($schema);

        return FiscalYearRegistry::query()->updateOrCreate(
            [
                'company_id' => $company->id,
                'fiscal_year_id' => $fiscalYear['id'],
            ],
            [
                'tenant_id' => $organization->id,
                'company_database_connection_id' => $connection->id,
                'name' => $fiscalYear['name'],
                'schema_name' => $schema,
                'start_date' => $fiscalYear['start_date'],
                'end_date' => $fiscalYear['end_date'],
                'status' => 'open',
                'is_active' => true,
            ],
        );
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
