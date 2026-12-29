<?php

namespace Tests\Feature;

use App\Jobs\Concerns\RunsInTenantContext;
use App\Jobs\Middleware\ResolveTenantJobContext;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyDatabaseConnection;
use App\Modules\CentralModule\v1\Company\Models\FiscalYearRegistry;
use App\Modules\CentralModule\v1\Company\Services\CompanyService;
use App\Modules\CentralModule\v1\Platform\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Tenant\Models\Tenant;
use App\Modules\TransactionModules\v1\ERP\Services\FiscalYearService;
use App\Services\TenantDatabaseManager;
use App\Services\TenantProvisioner;
use App\Support\TenantContext;
use App\Support\TenantStorage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class DynamicTenantDatabaseTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate', [
            '--database' => 'central',
            '--path' => 'database/migrations',
            '--force' => true,
        ]);
    }

    /**
     * @return array{tenant: Tenant, company: Company, user_id: string, connection: CompanyDatabaseConnection, registry: FiscalYearRegistry}
     */
    private function registerTenant(string $slug = 'acme-corp'): array
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Jane Owner',
            'email' => Str::lower($slug).'@example.test',
            'password' => 'secret123',
            'passwordConfirmation' => 'secret123',
            'tenantName' => 'Acme Corp',
            'tenantSlug' => $slug,
        ])->assertStatus(201);

        $tenant = Company::query()->where('slug', $slug)->firstOrFail();
        $this->assertNull($tenant->tenant_database);

        // A company (with its own database and opening fiscal year) is created
        // from the tenant dashboard, not at registration time.
        $company = app(CompanyService::class)->create($tenant, [
            'name' => 'Acme Corp',
            'code' => strtoupper($slug),
            'currency' => 'USD',
            'fiscalYear' => 2026,
            'startDate' => '2026-01-01',
            'endDate' => '2026-12-31',
            'timezone' => 'Asia/Kolkata',
        ]);

        $connection = CompanyDatabaseConnection::query()->where('company_id', $company->id)->firstOrFail();
        $registry = FiscalYearRegistry::query()->where('company_id', $company->id)->firstOrFail();

        return [
            'tenant' => $tenant,
            'company' => $company,
            'user_id' => (string) $response->json('user.id'),
            'connection' => $connection,
            'registry' => $registry,
        ];
    }

    public function test_creating_a_company_provisions_a_separate_database_and_fiscal_schema(): void
    {
        ['tenant' => $tenant, 'company' => $company, 'connection' => $connection, 'registry' => $registry] = $this->registerTenant();

        $this->assertStringStartsWith('company_', $connection->database_name);
        $this->assertFalse($connection->is_primary);
        $this->assertSame($company->id, $connection->company_id);
        $this->assertSame('public', $connection->schema_name);

        $this->assertSame($company->id, $registry->company_id);
        $this->assertSame($connection->id, $registry->company_database_connection_id);
        $this->assertMatchesRegularExpression('/^fy_2026_\d{2}$/', $registry->schema_name);
        $this->assertTrue($registry->is_active);
    }

    public function test_user_fiscal_year_selection_resolves_schema_for_context(): void
    {
        ['tenant' => $tenant, 'company' => $company, 'user_id' => $userId, 'registry' => $first] = $this->registerTenant();

        $second = app(FiscalYearService::class)->create($tenant->id, $company->id, [
            'name' => 'FY 2027',
            'start_date' => '2027-01-01',
            'end_date' => '2027-12-31',
        ]);

        $secondRegistry = FiscalYearRegistry::query()
            ->where('company_id', $company->id)
            ->where('fiscal_year_id', $second->id)
            ->firstOrFail();

        $this->assertNotSame($first->schema_name, $secondRegistry->schema_name);

        DB::connection('tenant')->table('user_fiscal_years')->insert([
            'id' => (string) Str::uuid7(),
            'user_id' => $userId,
            'fiscal_year_id' => $secondRegistry->fiscal_year_id,
            'start_date' => '2027-01-01',
            'end_date' => '2027-12-31',
            'current_date' => now()->toDateString(),
        ]);

        $context = app(TenantDatabaseManager::class)->configureFor(
            tenant: $tenant,
            companyId: $company->id,
            fiscalYearId: null,
            userId: $userId,
            role: 'admin',
        );

        $this->assertSame($secondRegistry->fiscal_year_id, $context->fiscalYearId);
        $this->assertSame($secondRegistry->schema_name, $context->schema);

        app(TenantDatabaseManager::class)->reset();
    }

    public function test_adding_a_company_provisions_a_separate_database_and_schema(): void
    {
        ['tenant' => $tenant, 'company' => $company] = $this->registerTenant();

        $secondCompany = Company::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Acme West',
            'code' => 'WEST',
            'slug' => 'acme-west',
            'subdomain' => 'acme-west',
            'schema_name' => 'acme-west',
            'currency' => 'USD',
            'is_active' => true,
        ]);

        $connection = app(TenantProvisioner::class)->provisionCompany($tenant, $secondCompany, 2026);

        $this->assertNotSame('tenant_acme_corp', $connection->database_name);
        $this->assertStringStartsWith('company_', $connection->database_name);
        $this->assertFalse($connection->is_primary);

        $registry = FiscalYearRegistry::query()->where('company_id', $secondCompany->id)->firstOrFail();
        $this->assertSame($connection->id, $registry->company_database_connection_id);
        $this->assertTrue($registry->is_active);
        $this->assertNotSame($company->id, $secondCompany->id);
    }

    public function test_queued_job_middleware_sets_and_resets_tenant_context(): void
    {
        ['tenant' => $tenant, 'company' => $company, 'registry' => $registry] = $this->registerTenant();

        $job = new class
        {
            use RunsInTenantContext;
        };

        $job->forTenant($tenant->id, $company->id, $registry->fiscal_year_id, 'user-1');

        $seen = app(ResolveTenantJobContext::class)->handle($job, function () {
            return app(TenantContext::class)->schema;
        });

        $this->assertSame($registry->schema_name, $seen);
        $this->assertFalse(app()->bound(TenantContext::class));
    }

    public function test_tenant_storage_is_isolated_per_tenant(): void
    {
        ['tenant' => $tenant] = $this->registerTenant();

        TenantStorage::configure($tenant->id);
        TenantStorage::disk()->put('documents/sample.txt', 'tenant private file');

        $path = storage_path('app/tenants/'.$tenant->id.'/documents/sample.txt');
        $this->assertTrue(File::exists($path));

        File::deleteDirectory(storage_path('app/tenants/'.$tenant->id));
    }

    private function fiscalYearId(PlatformCompany $company): string
    {
        return (string) DB::connection('tenant')
            ->table('fiscal_years')
            ->where('company_id', $company->id)
            ->value('id');
    }
}
