<?php

namespace App\Modules\TransactionModules\v1\ERP\Services;

use App\Enums\ActiveInactive;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyDatabaseConnection;
use App\Modules\CentralModule\v1\Company\Models\FiscalYearRegistry;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Services\TenantSchemaManager;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class FiscalYearService
{
    public function __construct(private TenantSchemaManager $schemas) {}

    public function create(string $tenantId, string $companyId, array $data): object
    {
        $tenant = Company::query()->find($tenantId);
        $company = PlatformCompany::query()
            ->where('id', $companyId)
            ->where('company_id', $tenantId)
            ->first();

        if (! $tenant || ! $company) {
            abort(422, 'Company does not belong to this tenant.');
        }

        $connection = CompanyDatabaseConnection::query()
            ->where('company_id', $company->id)
            ->where('is_active', true)
            ->first();

        return $this->withCompanyDatabase($tenant, $connection, function () use ($tenantId, $companyId, $connection, $data) {
            $id = (string) Str::uuid7();
            $startDate = (string) $data['start_date'];
            $endDate = (string) $data['end_date'];
            $apiStatus = ($data['status'] ?? 'open') === 'closed' ? 'closed' : 'open';
            $recordStatus = $apiStatus === 'closed' ? ActiveInactive::Inactive->value : ActiveInactive::Active->value;

            $baseSchema = isset($data['schema_name']) && $data['schema_name'] !== ''
                ? (string) $data['schema_name']
                : $this->schemas->schemaNameFor($startDate, $endDate);

            $this->schemas->assertValidSchema($baseSchema);
            $schema = $this->schemas->uniqueSchemaName($companyId, $baseSchema);

            $record = [
                'id' => $id,
                'company_id' => $companyId,
                'name' => $data['name'],
                'schema_name' => $schema,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'assessment_year' => $data['assessment_year'] ?? null,
                'status' => $recordStatus,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $db = DB::connection('tenant');

            if (Schema::connection('tenant')->hasTable('fiscal_years')) {
                $db->table('fiscal_years')->insert($record);
            }

            $this->schemas->createSchemaAndMigrate($schema);

            $registry = FiscalYearRegistry::query()->updateOrCreate(
                ['company_id' => $companyId, 'fiscal_year_id' => $id],
                [
                    'tenant_id' => $tenantId,
                    'company_database_connection_id' => $connection?->id,
                    'name' => $data['name'],
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'status' => $apiStatus,
                    'is_active' => true,
                ],
            );

            if (Schema::connection('tenant')->hasTable('fiscal_years')) {
                DB::connection('tenant')->table('fiscal_years')
                    ->where('id', $id)
                    ->update(['schema_name' => $schema]);
            }

            return (object) array_merge($record, [
                'status' => $apiStatus,
                'schema_name' => $schema,
                'registry_id' => $registry->id,
            ]);
        });
    }

    private function withCompanyDatabase(Company $tenant, ?CompanyDatabaseConnection $connection, callable $callback): mixed
    {
        $previousTenantConfig = (array) config('database.connections.tenant');
        $previousDefault = (string) config('database.default');
        $driver = config('database.connections.tenant.driver');

        if ($driver === 'pgsql') {
            $config = $previousTenantConfig;
            $config['database'] = $connection?->database_name
                ?: ($tenant->tenant_database ?: 'tenant_'.$tenant->slug);
            $config['search_path'] = 'public';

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
            Config::set('database.default', 'tenant');
            DB::purge('tenant');
        }

        try {
            return $callback();
        } finally {
            if ($driver === 'pgsql') {
                Config::set('database.connections.tenant', $previousTenantConfig);
                DB::purge('tenant');
            }

            Config::set('database.default', $previousDefault);
        }
    }

    public function findOpenForCompany(string $tenantId, string $companyId, ?string $fiscalYearId = null): ?object
    {
        $query = DB::connection('tenant')->table('fiscal_years')->where('company_id', $companyId);

        if ($fiscalYearId) {
            $query->where('id', $fiscalYearId);
        }

        $record = $query->orderByDesc('start_date')->first();

        if (! $record) {
            return null;
        }

        if (($record->status ?? null) === ActiveInactive::Inactive->value) {
            $record->status = 'closed';
        } elseif (($record->status ?? null) === ActiveInactive::Active->value) {
            $record->status = 'open';
        }

        return $record;
    }

    public function assertOpen(string $tenantId, string $companyId, ?string $fiscalYearId = null): object
    {
        $fy = $this->findOpenForCompany($tenantId, $companyId, $fiscalYearId);

        if (! $fy) {
            abort(422, 'No fiscal year is configured for this company.');
        }

        if ($fy->status !== 'open') {
            abort(422, 'Fiscal year is closed.');
        }

        return $fy;
    }
}
