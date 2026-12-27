<?php

namespace App\Console\Commands;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyDatabaseConnection;
use App\Modules\CentralModule\v1\Company\Models\FiscalYearRegistry;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Services\TenantSchemaManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TenantMigrate extends Command
{
    protected $signature = 'tenant:migrate {slug} {--company-id=} {--fiscal-year-id=} {--fresh-schema=}';

    protected $description = 'Run master (public) or fiscal-year schema migrations for a tenant company database';

    public function __construct(private TenantSchemaManager $schemas)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $organization = Company::query()->where('slug', $this->argument('slug'))->first();

        if (! $organization) {
            $this->error('Tenant not found.');

            return self::FAILURE;
        }

        $company = $this->option('company-id')
            ? PlatformCompany::query()->where('company_id', $organization->id)->where('id', $this->option('company-id'))->first()
            : PlatformCompany::query()->where('company_id', $organization->id)->where('is_active', true)->orderBy('created_at')->first();

        if (! $company) {
            $this->error('Company not found for tenant.');

            return self::FAILURE;
        }

        $connection = CompanyDatabaseConnection::query()->where('company_id', $company->id)->where('is_active', true)->first();
        $database = $connection?->database_name ?: ($organization->tenant_database ?: 'tenant_'.$organization->slug);

        $fiscalYearId = $this->option('fiscal-year-id');
        $schema = 'public';

        if ($fiscalYearId) {
            $registry = FiscalYearRegistry::query()
                ->where('company_id', $company->id)
                ->where(function ($query) use ($fiscalYearId) {
                    $query->where('fiscal_year_id', $fiscalYearId)->orWhere('id', $fiscalYearId);
                })
                ->first();

            $schema = $this->option('fresh-schema') ?: ($registry?->schema_name ?: 'fy_'.str_replace('-', '_', (string) $fiscalYearId));
        }

        try {
            $this->schemas->assertValidSchema($schema);
        } catch (RuntimeException) {
            $this->error('Invalid schema name.');

            return self::FAILURE;
        }

        $previousTenantConfig = (array) config('database.connections.tenant');
        $previousDefault = (string) config('database.default');
        $driver = (string) config('database.connections.tenant.driver');

        if ($driver === 'pgsql') {
            Config::set('database.connections.tenant.database', $database);
            Config::set('database.connections.tenant.search_path', $schema.', public');
            DB::purge('tenant');
        }

        try {
            if ($driver === 'pgsql' && $schema !== 'public') {
                DB::connection('tenant')->statement('CREATE SCHEMA IF NOT EXISTS "'.$schema.'"');
            }

            $relativePath = $fiscalYearId ? 'database/module_migrations/fiscal' : 'database/module_migrations/master';

            if (! is_dir(base_path($relativePath))) {
                $this->warn('Migration directory not found: '.base_path($relativePath));
            } else {
                Artisan::call('migrate', ['--database' => 'tenant', '--path' => $relativePath, '--force' => true]);
                $this->info(Artisan::output());
            }

            $this->info("Migrations applied for tenant database {$database} (schema: {$schema}).");

            return self::SUCCESS;
        } finally {
            if ($driver === 'pgsql') {
                Config::set('database.connections.tenant', $previousTenantConfig);
                DB::purge('tenant');
            }

            Config::set('database.default', $previousDefault);
        }
    }
}
