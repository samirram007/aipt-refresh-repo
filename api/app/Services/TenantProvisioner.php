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
use App\Modules\BaseModules\v1\VoucherConfig\Database\Seeders\VoucherClassSeeder;
use App\Modules\BaseModules\v1\VoucherType\Database\Seeders\VoucherTypeSeeder;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Currency\Models\Currency;
use App\Modules\TransactionModules\v1\Taxation\Database\Seeders\TaxationDemoSeeder;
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
    public function __construct(
        private TenantSchemaManager $schemas,
        private CompanyAccessProvisioner $access,
    ) {}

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

        while (
            Company::withTrashed()
                ->whereRaw('LOWER(database_name) = ?', [strtolower($candidate)])
                ->exists()
        ) {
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
     * @return array{tenant: Tenant, company: Company, domain: string, database: string, domainUrl: string, connection: Company, fiscalYear: array<string, mixed>}
     */
    public function provision(Company $tenant, User $owner, array $options = []): array
    {
        $database = $tenant->database_name ?: $this->databaseNameFor($tenant->slug);
        $fiscalYear = (int) ($options['fiscalYear'] ?? $tenant->fiscal_year ?? date('Y'));
        $timezone = trim((string) ($options['timezone'] ?? '')) ?: $tenant->resolvedTimezone();
        $customDomain = isset($options['domain']) && $options['domain'] !== ''
            ? Str::lower((string) $options['domain'])
            : null;
        $domainName = $customDomain ?: $this->defaultDomainFor($tenant->slug);

        $this->createTenantDatabase($database);
        $this->configureTenantConnection($database, $timezone);
        $this->runMigrations('master');
        $this->configureTenantConnection($database, $timezone);

        $this->access->seedCentral();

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
        (new VoucherClassSeeder)->run();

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

        $company->forceFill([
            'database_name' => $database,
            'schema_name' => 'public',
        ])->save();

        $this->access->seedCompany((string) $company->id);

        $fiscal = $this->createDefaultFiscalYear($company, $fiscalYear, null, null, $timezone);
        $this->createFiscalYearSchema($company, $company, [
            'id' => $fiscal['id'],
            'name' => 'FY '.$fiscalYear,
            'start_date' => $fiscal['start_date'],
            'end_date' => $fiscal['end_date'],
        ], $fiscal['schema']);

        $this->configureTenantConnection($database, $timezone);

        $this->syncTenantAdmin($owner, $company->id, $fiscal['id'], $fiscal['start_date'], $fiscal['end_date']);

        (new TaxationDemoSeeder((string) $company->id))->run();

        $domain = $domainName;

        foreach ((array) config('platform.default_modules', []) as $module) {
            CompanyModule::query()->firstOrCreate(
                ['company_id' => $company->id, 'module' => $module],
                [
                    'is_enabled' => true,
                ],
            );
        }

        $tenantSettings = (array) ($tenant->settings ?? []);
        $tenantSettings['timezone'] = $timezone;
        unset($tenantSettings['database_timezone']);

        $tenant->forceFill([
            'subdomain' => Str::lower($tenant->slug),
            'schema_name' => 'public',
            'settings' => $tenantSettings,
            'fiscal_year' => $fiscalYear,
            'status' => 'active',
        ])->save();

        return [
            'tenant' => $tenant->refresh(),
            'company' => $company,
            'domain' => $domain,
            'database' => $database,
            'domainUrl' => $this->domainUrl($domainName),
            'connection' => $company,
            'fiscalYear' => $fiscal,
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
        ?string $databaseName = null,
        bool $createFiscalYear = true,
        ?string $fiscalYearName = null,
    ): Company {
        if ($company->database_name) {
            return $company;
        }

        $previousTenantConfig = (array) config('database.connections.company');
        $previousDefault = (string) config('database.default');
        $driver = (string) config('database.connections.company.driver');

        try {
            $database = $databaseName ?: $this->companyDatabaseNameFor($tenant, $company);
            $companySettings = (array) ($company->settings ?? []);
            $timezone = array_key_exists('timezone', $companySettings)
                ? $company->resolvedTimezone()
                : (trim((string) $timezone) ?: $tenant->resolvedTimezone());
            $resolvedYear = $year ?? (int) ($tenant->fiscal_year ?: date('Y', strtotime($startDate ?: 'now')));
            $resolvedStart = $startDate ?: sprintf('%04d-01-01', $resolvedYear);
            $resolvedEnd = $endDate ?: sprintf('%04d-12-31', $resolvedYear);

            $this->createTenantDatabase($database);
            $this->configureTenantConnection($database, $timezone);
            $this->runMigrations('master');
            $this->configureTenantConnection($database, $timezone);

            $this->access->seedCentral();

            if (DB::connection('company')->table('account_natures')->count() === 0) {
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
                (new VoucherClassSeeder)->run();
            }

            $this->access->seedCompany((string) $company->id);

            $companySettings['timezone'] = $timezone;
            unset($companySettings['database_timezone']);

            $company->forceFill([
                'database_name' => $database,
                'schema_name' => 'public',
                'settings' => $companySettings,
            ])->save();

            if ($createFiscalYear) {
                $resolvedName = trim((string) $fiscalYearName) ?: 'FY '.$resolvedYear;
                $fiscal = $this->createDefaultFiscalYear($company, $resolvedYear, $resolvedStart, $resolvedEnd, $timezone, $resolvedName);
                $this->createFiscalYearSchema($company, $company, [
                    'id' => $fiscal['id'],
                    'name' => $resolvedName,
                    'start_date' => $fiscal['start_date'],
                    'end_date' => $fiscal['end_date'],
                ], $fiscal['schema']);

                $this->configureTenantConnection($database, $timezone);

                if ($ownerUser !== null) {
                    $this->syncTenantAdmin($ownerUser, $company->id, $fiscal['id'], $resolvedStart, $resolvedEnd);
                }
            } elseif ($ownerUser !== null) {
                $this->syncTenantAdmin($ownerUser, $company->id, null);
            }

            (new TaxationDemoSeeder((string) $company->id))->run();

            return $company->fresh();
        } finally {
            if ($driver === 'pgsql') {
                Config::set('database.connections.company', $previousTenantConfig);
                DB::purge('company');
            }

            Config::set('database.default', $previousDefault);
        }
    }

    /**
     * Create the schema and fiscal_years row for one more fiscal year of a
     * company that already has a database connection. Safe to call again for
     * the same year.
     */
    public function provisionFiscalYear(
        Company $tenant,
        Company $company,
        int $year,
        string $status = 'open',
        bool $isActive = true,
        ?string $startDate = null,
        ?string $endDate = null,
        ?string $name = null,
    ): FiscalYear {
        $fiscalName = trim((string) $name) ?: 'FY '.$year;
        $connection = $company->database_name ? $company : null;

        if (! $connection) {
            throw new RuntimeException('Company database connection not found. Provision the company first.');
        }

        $previousTenantConfig = (array) config('database.connections.company');
        $previousDefault = (string) config('database.default');
        $driver = (string) config('database.connections.company.driver');

        try {
            $timezone = $company->resolvedTimezone();
            $this->configureTenantConnection($connection->database_name, $timezone);

            if (! Schema::connection('company')->hasTable('fiscal_years')) {
                throw new RuntimeException('The company fiscal_years table does not exist.');
            }

            $statusValue = ($status === 'closed' || ! $isActive)
                ? ActiveInactive::Inactive->value
                : ActiveInactive::Active->value;

            $existing = DB::connection('company')->table('fiscal_years')
                ->where('company_id', $company->id)
                ->where('name', $fiscalName)
                ->first();

            if ($existing) {
                $schema = (string) ($existing->schema_name ?: $this->schemas->schemaNameFor($existing->start_date, $existing->end_date));

                if ($driver === 'pgsql') {
                    $present = DB::connection('company')->selectOne(
                        'select 1 as present from pg_namespace where nspname = ?',
                        [$schema],
                    );

                    if (! $present) {
                        $this->schemas->createSchemaAndMigrate($schema);
                    }
                }

                $update = ['status' => $statusValue, 'updated_at' => now()];
                if (empty($existing->schema_name)) {
                    $update['schema_name'] = $schema;
                }

                DB::connection('company')->table('fiscal_years')->where('id', $existing->id)->update($update);

                return FiscalYear::query()->findOrFail($existing->id);
            }

            $fiscal = $this->createDefaultFiscalYear($company, $year, $startDate, $endDate, $timezone, $fiscalName);
            $this->createFiscalYearSchema($company, $connection, [
                'id' => $fiscal['id'],
                'name' => $fiscalName,
                'start_date' => $fiscal['start_date'],
                'end_date' => $fiscal['end_date'],
            ], $fiscal['schema']);

            DB::connection('company')->table('fiscal_years')
                ->where('id', $fiscal['id'])
                ->update(['status' => $statusValue]);

            return FiscalYear::query()->findOrFail($fiscal['id']);
        } finally {
            if ($driver === 'pgsql') {
                Config::set('database.connections.company', $previousTenantConfig);
                DB::purge('company');
            }

            Config::set('database.default', $previousDefault);
        }
    }

    /**
     * Run a callback inside the company's public schema and restore the
     * previous connection configuration afterwards.
     */
    public function withCompanyDatabase(Company $company, callable $callback): mixed
    {
        $database = (string) ($company->database_name ?? '');

        if ($database === '') {
            throw new RuntimeException('Company database connection not found.');
        }

        $previousTenantConfig = (array) config('database.connections.company');
        $previousDefault = (string) config('database.default');
        $driver = (string) config('database.connections.company.driver');

        $this->configureTenantConnection($database, $company->resolvedTimezone());

        try {
            return $callback();
        } finally {
            if ($driver === 'pgsql' || ($previousTenantConfig['database'] ?? ':memory:') !== ':memory:') {
                Config::set('database.connections.company', $previousTenantConfig);
                DB::purge('company');
            }

            Config::set('database.default', $previousDefault);
        }
    }

    public function renameCompanyDatabase(string $oldName, string $newName): void
    {
        $driver = (string) config('database.connections.company.driver');

        if ($oldName === $newName) {
            return;
        }

        if ($driver === 'pgsql') {
            foreach ([$oldName, $newName] as $name) {
                if (! preg_match('/^[A-Za-z0-9_][A-Za-z0-9_-]{0,62}$/', $name)) {
                    throw new RuntimeException('Invalid company database name.');
                }
            }

            DB::purge('company');

            $exists = DB::connection('central')->selectOne(
                'select 1 as present from pg_database where datname = ?',
                [$newName],
            );

            if ($exists) {
                throw new RuntimeException('The database '.$newName.' already exists.');
            }

            DB::connection('central')->statement(
                'select pg_terminate_backend(pid) from pg_stat_activity where datname = ? and pid <> pg_backend_pid()',
                [$oldName],
            );

            $oldQuoted = '"'.str_replace('"', '""', $oldName).'"';
            $newQuoted = '"'.str_replace('"', '""', $newName).'"';
            DB::connection('central')->statement("ALTER DATABASE {$oldQuoted} RENAME TO {$newQuoted}");

            return;
        }

        if ($driver === 'sqlite' && config('database.connections.company.database') !== ':memory:') {
            $oldPath = $this->sqlitePathFor($oldName);
            $newPath = $this->sqlitePathFor($newName);

            if (File::exists($newPath)) {
                throw new RuntimeException('The database '.$newName.' already exists.');
            }

            if (File::exists($oldPath)) {
                File::move($oldPath, $newPath);
            }
        }
    }

    public function removeCompanyDatabase(Company $company): void
    {
        $database = (string) ($company->database_name ?? '');

        if ($database === '') {
            return;
        }

        $driver = (string) config('database.connections.company.driver');

        if ($driver === 'pgsql') {
            if (! preg_match('/^[A-Za-z0-9_][A-Za-z0-9_-]{0,62}$/', $database)) {
                throw new RuntimeException('Invalid company database name.');
            }

            DB::purge('company');
            $quoted = '"'.str_replace('"', '""', $database).'"';
            DB::connection('central')->statement("DROP DATABASE IF EXISTS {$quoted} WITH (FORCE)");
        } elseif ($driver === 'sqlite' && config('database.connections.company.database') !== ':memory:') {
            $path = $this->sqlitePathFor($database);

            if (File::exists($path)) {
                File::delete($path);
            }
        }

    }

    public function deprovision(Company $tenant): void
    {
        $companyIds = Company::query()->where('tenant_id', $tenant->id)->pluck('id');
        $connections = Company::query()->whereIn('id', $companyIds)->get();
        $databases = $connections->pluck('database_name')->filter()->unique()->values();

        if ($tenant->database_name) {
            $databases->push($tenant->database_name);
        }

        CompanyModule::query()->whereIn('company_id', $companyIds)->delete();
        Company::query()->where('tenant_id', $tenant->id)->delete();

        $driver = (string) config('database.connections.company.driver');

        if ($driver === 'pgsql') {
            DB::purge('company');
        }

        foreach ($databases->unique() as $database) {
            try {

                if ($driver === 'pgsql') {
                    if (! preg_match('/^[A-Za-z0-9_][A-Za-z0-9_-]{0,62}$/', $database)) {
                        continue;
                    }

                    $quoted = '"'.str_replace('"', '""', $database).'"';
                    DB::connection('central')->statement("DROP DATABASE IF EXISTS {$quoted} WITH (FORCE)");
                } elseif ($driver === 'sqlite' && config('database.connections.company.database') !== ':memory:') {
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
        $tenant = DB::connection('company');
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

            $this->access->assignRole($userId, $centralUser->role === 'admin' ? 'ADMIN' : 'EMPLOYEE');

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
    private function syncTenantAdmin(User $ownerUser, string $companyId, ?string $fiscalYearId, ?string $startDate = null, ?string $endDate = null): void
    {
        $userTable = DB::connection('company')->table('users');
        $userId = (string) $ownerUser->getKey();
        $existing = $userTable->where('id', $userId)->first();

        if (! $existing) {
            $existing = $userTable->where('email', $ownerUser->email)->first();

            if ($existing) {
                $userTable->where('id', $existing->id)->update([
                    'id' => $userId,
                    'company_id' => $companyId,
                ]);
            } else {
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
            }
        } else {
            $userTable->where('id', $userId)->update(['company_id' => $companyId]);
        }
        $this->access->assignRole($userId, 'ADMIN');

        if ($fiscalYearId && ! DB::connection('company')->table('user_fiscal_years')->where('user_id', $userId)->where('fiscal_year_id', $fiscalYearId)->exists()) {
            DB::connection('company')->table('user_fiscal_years')->insert([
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
        $driver = config('database.connections.company.driver');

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

        if ($driver === 'sqlite' && config('database.connections.company.database') !== ':memory:') {
            $path = $this->sqlitePathFor($database);
            File::ensureDirectoryExists(dirname($path));

            if (! File::exists($path)) {
                File::put($path, '');
            }
        }
    }

    private function configureTenantConnection(string $database, ?string $timezone = null): void
    {
        $config = config('database.connections.company');
        $driver = $config['driver'] ?? 'pgsql';

        if ($timezone !== null && in_array($timezone, timezone_identifiers_list(), true)) {
            Config::set('database.connections.company.timezone', $timezone);
        }

        if ($driver === 'sqlite') {
            if (($config['database'] ?? ':memory:') === ':memory:') {
                return;
            }

            $path = $this->sqlitePathFor($database);

            if (($config['database'] ?? null) !== $path) {
                Config::set('database.connections.company.database', $path);
                DB::purge('company');
            }

            return;
        }

        Config::set('database.connections.company.database', $database);
        Config::set('database.connections.company.search_path', 'public');
        DB::purge('company');
    }

    private function runMigrations(string $folder, string $connection = 'company'): void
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
    private function createDefaultFiscalYear(Company $company, int $year, ?string $startDate = null, ?string $endDate = null, string $timezone = 'Asia/Kolkata', ?string $name = null): array
    {
        $fiscalYearId = (string) Str::uuid7();
        $startDate = $startDate ?: sprintf('%04d-01-01', $year);
        $endDate = $endDate ?: sprintf('%04d-12-31', $year);
        $tenant = DB::connection('company');

        if (Schema::connection('company')->hasTable('fiscal_years')) {
            $tenant->table('fiscal_years')->insert([
                'id' => $fiscalYearId,
                'company_id' => $company->id,
                'name' => trim((string) $name) ?: 'FY '.$year,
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
        Company $company,
        Company $connection,
        array $fiscalYear,
        string $schema,
    ): void {
        $this->schemas->createSchemaAndMigrate($schema);

        $this->configureTenantConnection($connection->database_name, $company->resolvedTimezone());
        DB::connection('company')->table('fiscal_years')->where('id', $fiscalYear['id'])->update(['schema_name' => $schema]);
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
