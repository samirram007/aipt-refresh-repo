<?php

namespace App\Modules\TransactionModules\v1\ERP\Services;

use App\Enums\ActiveInactive;
use App\Modules\CentralModule\v1\Company\Models\Company;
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
        $company = Company::query()
            ->where('id', $companyId)
            ->where('tenant_id', $tenantId)
            ->first();

        if (! $tenant || ! $company) {
            abort(422, 'Company does not belong to this tenant.');
        }

        $connection = $company;

        return $this->withCompanyDatabase($tenant, $connection, function () use ($companyId, $data) {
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

            $db = DB::connection('company');

            if (Schema::connection('company')->hasTable('fiscal_years')) {
                $db->table('fiscal_years')->insert($record);
            }

            $this->schemas->createSchemaAndMigrate($schema);

            if (Schema::connection('company')->hasTable('fiscal_years')) {
                DB::connection('company')->table('fiscal_years')
                    ->where('id', $id)
                    ->update(['schema_name' => $schema]);
            }

            return (object) array_merge($record, [
                'status' => $apiStatus,
                'schema_name' => $schema,
            ]);
        });
    }

    private function withCompanyDatabase(Company $tenant, ?Company $connection, callable $callback): mixed
    {
        $previousTenantConfig = (array) config('database.connections.company');
        $previousDefault = (string) config('database.default');
        $driver = config('database.connections.company.driver');

        if ($driver === 'pgsql') {
            $config = $previousTenantConfig;
            $config['database'] = $connection?->database_name
                ?: ($tenant->database_name ?: 'tenant_'.$tenant->slug);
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

            Config::set('database.connections.company', $config);
            Config::set('database.default', 'company');
            DB::purge('company');
        }

        try {
            return $callback();
        } finally {
            if ($driver === 'pgsql') {
                Config::set('database.connections.company', $previousTenantConfig);
                DB::purge('company');
            }

            Config::set('database.default', $previousDefault);
        }
    }

    public function findOpenForCompany(string $tenantId, string $companyId, ?string $fiscalYearId = null): ?object
    {
        $query = DB::connection('company')->table('fiscal_years')->where('company_id', $companyId);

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
