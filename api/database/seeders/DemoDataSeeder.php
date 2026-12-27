<?php

namespace Database\Seeders;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyDatabaseConnection;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Company\Models\CompanyUser;
use App\Modules\CentralModule\v1\Company\Models\FiscalYearRegistry;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use App\Modules\CentralModule\v1\Platform\Models\TenantDomain;
use App\Modules\TenantModules\v1\User\Models\User;
use App\Services\TenantProvisioner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Demo tenants for the platform admin panel. Safe to re-run.
 *
 * Every tenant has several companies. Every company has a database connection
 * and two fiscal years (the previous year is closed, the current year is open).
 */
class DemoDataSeeder extends Seeder
{
    private const DEMO_PASSWORD = 'Password123!';

    public function run(): void
    {
        PlatformUser::query()->updateOrCreate(
            ['email' => 'developer@platform.local'],
            [
                'name' => 'Platform Developer',
                'role' => 'developer',
                'password' => self::DEMO_PASSWORD,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $maintainer = PlatformUser::query()->updateOrCreate(
            ['email' => 'ops@platform.local'],
            [
                'name' => 'Platform Maintainer',
                'role' => 'maintainer',
                'password' => self::DEMO_PASSWORD,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        foreach ($this->tenants() as $data) {
            $this->seedTenant($data);
        }

        $this->command?->info('Demo platform users: admin@platform.local (admin), developer@platform.local (developer), '.$maintainer->email.' (maintainer)');
        $this->command?->info('Demo tenants: Northwind Traders (3 companies), Blue Harbor Logistics (2 companies), Sunrise Retail (3 companies)');
        $this->command?->info('Each company has its own database and two fiscal years (previous closed, current open).');
        $this->command?->info('Tenant user password: '.self::DEMO_PASSWORD);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function tenants(): array
    {
        return [
            [
                'name' => 'Northwind Traders',
                'slug' => 'northwind',
                'subdomain' => 'northwind',
                'plan' => 'business',
                'status' => 'active',
                'fiscal_year' => 2026,
                'owner_name' => 'Ava Patel',
                'owner_email' => 'ava@northwind.test',
                'settings' => ['timezone' => 'America/New_York', 'invoiceFooter' => 'Northwind Traders Inc.'],
                'modules' => ['crm' => true, 'erp' => true, 'documents' => true, 'hr' => false],
                'companies' => [
                    ['name' => 'Northwind East', 'code' => 'NE', 'currency' => 'USD'],
                    ['name' => 'Northwind West', 'code' => 'NW', 'currency' => 'USD'],
                    ['name' => 'Northwind Services', 'code' => 'NS', 'currency' => 'CAD'],
                ],
                'fiscal_years' => [2025 => 'closed', 2026 => 'open'],
                'domains' => [
                    ['domain' => 'northwind.demo', 'primary' => true, 'company' => null],
                    ['domain' => 'east.northwind.demo', 'primary' => false, 'company' => 'NE'],
                    ['domain' => 'west.northwind.demo', 'primary' => false, 'company' => 'NW'],
                ],
                'users' => [
                    ['name' => 'Ava Patel', 'email' => 'ava@northwind.test', 'role' => 'admin'],
                    ['name' => 'Noah Kim', 'email' => 'noah@northwind.test', 'role' => 'manager'],
                    ['name' => 'Priya Raman', 'email' => 'priya@northwind.test', 'role' => 'accountant'],
                    ['name' => 'Tom Becker', 'email' => 'tom@northwind.test', 'role' => 'user'],
                ],
                'access' => [
                    ['email' => 'ava@northwind.test', 'companies' => ['NE', 'NW', 'NS'], 'role' => 'admin', 'default' => 'NE'],
                    ['email' => 'noah@northwind.test', 'companies' => ['NW'], 'role' => 'manager', 'default' => 'NW'],
                    ['email' => 'priya@northwind.test', 'companies' => ['NE', 'NW'], 'role' => 'accountant', 'default' => 'NE'],
                    ['email' => 'tom@northwind.test', 'companies' => ['NS'], 'role' => 'user', 'default' => 'NS'],
                ],
                'company_modules' => [
                    ['company' => 'NS', 'module' => 'documents', 'enabled' => false],
                    ['company' => 'NW', 'module' => 'crm', 'enabled' => true],
                ],
            ],
            [
                'name' => 'Blue Harbor Logistics',
                'slug' => 'blue-harbor',
                'subdomain' => 'blue-harbor',
                'plan' => 'starter',
                'status' => 'active',
                'fiscal_year' => 2026,
                'owner_name' => 'Maya Chen',
                'owner_email' => 'maya@blueharbor.test',
                'settings' => ['timezone' => 'Europe/Amsterdam', 'invoiceFooter' => 'Blue Harbor Logistics B.V.'],
                'modules' => ['crm' => true, 'erp' => false, 'documents' => false, 'hr' => false],
                'companies' => [
                    ['name' => 'Blue Harbor Freight', 'code' => 'BHF', 'currency' => 'EUR'],
                    ['name' => 'Blue Harbor Warehousing', 'code' => 'BHW', 'currency' => 'EUR'],
                ],
                'fiscal_years' => [2025 => 'closed', 2026 => 'open'],
                'domains' => [
                    ['domain' => 'blueharbor.demo', 'primary' => true, 'company' => null],
                    ['domain' => 'freight.blueharbor.demo', 'primary' => false, 'company' => 'BHF'],
                ],
                'users' => [
                    ['name' => 'Maya Chen', 'email' => 'maya@blueharbor.test', 'role' => 'admin'],
                    ['name' => 'Ruben Vos', 'email' => 'ruben@blueharbor.test', 'role' => 'manager'],
                ],
                'access' => [
                    ['email' => 'maya@blueharbor.test', 'companies' => ['BHF', 'BHW'], 'role' => 'admin', 'default' => 'BHF'],
                    ['email' => 'ruben@blueharbor.test', 'companies' => ['BHW'], 'role' => 'manager', 'default' => 'BHW'],
                ],
                'company_modules' => [
                    ['company' => 'BHW', 'module' => 'crm', 'enabled' => false],
                ],
            ],
            [
                'name' => 'Sunrise Retail',
                'slug' => 'sunrise-retail',
                'subdomain' => 'sunrise',
                'plan' => 'enterprise',
                'status' => 'suspended',
                'fiscal_year' => 2025,
                'owner_name' => 'Liam Ortiz',
                'owner_email' => 'liam@sunrise.test',
                'settings' => ['timezone' => 'America/Los_Angeles', 'invoiceFooter' => 'Sunrise Retail Group LLC'],
                'modules' => ['crm' => true, 'erp' => true, 'documents' => true, 'hr' => true],
                'companies' => [
                    ['name' => 'Sunrise Stores', 'code' => 'SRS', 'currency' => 'USD'],
                    ['name' => 'Sunrise Online', 'code' => 'SRO', 'currency' => 'USD'],
                    ['name' => 'Sunrise Wholesale', 'code' => 'SRW', 'currency' => 'MXN'],
                ],
                'fiscal_years' => [2024 => 'closed', 2025 => 'closed'],
                'domains' => [
                    ['domain' => 'sunrise.demo', 'primary' => true, 'company' => null],
                    ['domain' => 'online.sunrise.demo', 'primary' => false, 'company' => 'SRO'],
                    ['domain' => 'wholesale.sunrise.demo', 'primary' => false, 'company' => 'SRW'],
                ],
                'users' => [
                    ['name' => 'Liam Ortiz', 'email' => 'liam@sunrise.test', 'role' => 'admin'],
                    ['name' => 'Grace Lin', 'email' => 'grace@sunrise.test', 'role' => 'manager'],
                    ['name' => 'Omar Haddad', 'email' => 'omar@sunrise.test', 'role' => 'user'],
                ],
                'access' => [
                    ['email' => 'liam@sunrise.test', 'companies' => ['SRS', 'SRO', 'SRW'], 'role' => 'admin', 'default' => 'SRS'],
                    ['email' => 'grace@sunrise.test', 'companies' => ['SRO'], 'role' => 'manager', 'default' => 'SRO'],
                    ['email' => 'omar@sunrise.test', 'companies' => ['SRW'], 'role' => 'user', 'default' => 'SRW'],
                ],
                'company_modules' => [
                    ['company' => 'SRW', 'module' => 'hr', 'enabled' => false],
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function seedTenant(array $data): void
    {
        $organization = Company::query()->updateOrCreate(
            ['slug' => $data['slug']],
            [
                'name' => $data['name'],
                'subdomain' => $data['subdomain'],
                'schema_name' => 'public',
                'tenant_database' => 'tenant_'.str_replace('-', '_', $data['slug']),
                'plan' => $data['plan'],
                'status' => $data['status'],
                'fiscal_year' => $data['fiscal_year'],
                'owner_name' => $data['owner_name'],
                'owner_email' => $data['owner_email'],
                'settings' => $data['settings'],
                'is_group_company' => false,
            ],
        );

        $companies = [];

        foreach ($data['companies'] as $companyData) {
            $companies[$companyData['code']] = PlatformCompany::query()->updateOrCreate(
                ['company_id' => $organization->id, 'code' => $companyData['code']],
                [
                    'name' => $companyData['name'],
                    'currency' => $companyData['currency'],
                    'is_active' => true,
                ],
            );
        }

        // Drop companies from an older demo set, so the tenant matches this file.
        PlatformCompany::query()
            ->where('company_id', $organization->id)
            ->whereNotIn('code', array_keys($companies))
            ->get()
            ->each(fn (PlatformCompany $stale) => $stale->delete());

        foreach ($companies as $code => $company) {
            $this->seedCompanyDatabase($organization, $company, $data['fiscal_years']);
        }

        foreach ($data['domains'] as $domainData) {
            $company = $domainData['company'] ? ($companies[$domainData['company']] ?? null) : null;

            TenantDomain::query()->updateOrCreate(
                ['domain' => $domainData['domain']],
                [
                    'tenant_id' => $organization->id,
                    'company_id' => $company?->id,
                    'is_primary' => (bool) $domainData['primary'],
                    'status' => 'active',
                    'verified_at' => now(),
                ],
            );
        }

        foreach ($data['modules'] as $module => $enabled) {
            $defaultCompany = reset($companies);
            if ($defaultCompany) {
                CompanyModule::query()->updateOrCreate(
                    ['company_id' => $defaultCompany->id, 'module' => $module],
                    [
                        'tenant_id' => $organization->id,
                        'is_enabled' => $enabled,
                    ],
                );
            }
        }

        foreach ($data['users'] as $userData) {
            User::query()->updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => self::DEMO_PASSWORD,
                    'company_id' => $organization->id,
                    'role' => $userData['role'],
                ],
            );
        }

        foreach ($data['access'] as $access) {
            $user = User::query()->where('email', $access['email'])->first();

            if (! $user) {
                continue;
            }

            foreach ($access['companies'] as $code) {
                $company = $companies[$code] ?? null;

                if (! $company) {
                    continue;
                }

                CompanyUser::query()->updateOrCreate(
                    ['company_id' => $company->id, 'user_id' => $user->id],
                    [
                        'tenant_id' => $organization->id,
                        'role' => $access['role'],
                        'is_default' => $access['default'] === $code,
                        'status' => 'active',
                    ],
                );
            }
        }

        foreach ($data['company_modules'] as $override) {
            $company = $companies[$override['company']] ?? null;

            if (! $company) {
                continue;
            }

            CompanyModule::query()->updateOrCreate(
                ['company_id' => $company->id, 'module' => $override['module']],
                [
                    'tenant_id' => $organization->id,
                    'is_enabled' => (bool) $override['enabled'],
                ],
            );
        }
    }

    /**
     * Create the real database, schemas and fiscal years when the tenant
     * connection is PostgreSQL. Other drivers get metadata rows only.
     *
     * @param  array<int, string>  $fiscalYears  Year => status pairs.
     */
    private function seedCompanyDatabase(Company $organization, PlatformCompany $company, array $fiscalYears): void
    {
        if ((string) config('database.connections.tenant.driver') === 'pgsql') {
            $this->provisionCompanyDatabase($organization, $company, $fiscalYears);

            return;
        }

        $this->storeCompanyMetadata($organization, $company, $fiscalYears);
    }

    /**
     * @param  array<int, string>  $fiscalYears  Year => status pairs.
     */
    private function provisionCompanyDatabase(Company $organization, PlatformCompany $company, array $fiscalYears): void
    {
        $provisioner = app(TenantProvisioner::class);
        $openYear = array_search('open', $fiscalYears, true);
        $currentYear = $openYear !== false ? (int) $openYear : (int) array_key_last($fiscalYears);

        $connection = CompanyDatabaseConnection::query()->where('company_id', $company->id)->first();

        // A row can exist without a real database when it came from metadata-only seeding.
        if ($connection && ! $this->databaseExists($connection->database_name)) {
            FiscalYearRegistry::query()->where('company_id', $company->id)->delete();
            $connection->delete();
            $connection = null;
        }

        if (! $connection) {
            $provisioner->provisionCompany($organization, $company, $currentYear);
        }

        foreach ($fiscalYears as $year => $status) {
            $provisioner->provisionFiscalYear($organization, $company, (int) $year, $status, $status === 'open');
        }
    }

    private function databaseExists(string $database): bool
    {
        return DB::connection('central')->selectOne(
            'select 1 as present from pg_database where datname = ?',
            [$database],
        ) !== null;
    }

    /**
     * @param  array<int, string>  $fiscalYears  Year => status pairs.
     */
    private function storeCompanyMetadata(Company $organization, PlatformCompany $company, array $fiscalYears): void
    {
        $database = 'company_'.str_replace('-', '_', $organization->slug).'_'.strtolower($company->code);

        $connection = CompanyDatabaseConnection::query()->updateOrCreate(
            ['company_id' => $company->id],
            [
                'company_id' => $organization->id,
                'connection_name' => 'company_'.strtolower($company->code),
                'database_name' => $database,
                'schema_name' => 'public',
                'is_primary' => true,
                'is_active' => true,
                'last_verified_at' => now(),
            ],
        );

        foreach ($fiscalYears as $year => $status) {
            FiscalYearRegistry::query()->updateOrCreate(
                [
                    'company_id' => $company->id,
                    'schema_name' => sprintf('fy_%d_%02d', $year, ($year + 1) % 100),
                ],
                [
                    'company_id' => $organization->id,
                    'company_database_connection_id' => $connection->id,
                    'name' => 'FY '.$year,
                    'start_date' => sprintf('%04d-01-01', $year),
                    'end_date' => sprintf('%04d-12-31', $year),
                    'status' => $status,
                    'is_active' => $status === 'open',
                ],
            );
        }
    }
}
