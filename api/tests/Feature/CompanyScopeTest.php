<?php

namespace Tests\Feature;

use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Models\TenantModule;
use App\Modules\CentralModule\v1\Platform\Services\CompanyApplicationService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Tests\TestCase;

class CompanyScopeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate', ['--database' => 'central', '--path' => 'database/migrations', '--force' => true]);
    }

    /**
     * @return array{tenant: Tenant, company: PlatformCompany, second: PlatformCompany, user: User}
     */
    private function makeTenant(): array
    {
        $tenant = Company::query()->create([
            'name' => 'Acme Corp '.Str::upper(Str::random(4)),
            'slug' => 'acme-'.Str::lower(Str::random(5)),
            'subdomain' => 'acme-'.Str::lower(Str::random(5)),
            'schema_name' => 'public',
            'tenant_database' => 'tenant_acme',
            'status' => 'active',
            'fiscal_year' => 2026,
        ]);

        $company = PlatformCompany::query()->create([
            'company_id' => $tenant->id,
            'name' => 'Acme East',
            'code' => 'EAST',
            'currency' => 'USD',
            'is_active' => true,
        ]);

        $second = PlatformCompany::query()->create([
            'company_id' => $tenant->id,
            'name' => 'Acme West',
            'code' => 'WEST',
            'currency' => 'USD',
            'is_active' => true,
        ]);

        $user = User::query()->create([
            'name' => 'Tenant User',
            'email' => Str::lower(Str::random(8)).'@example.test',
            'password' => 'secret123',
            'domain' => $tenant->subdomain,
            'role' => 'admin',
        ]);

        foreach (['accounting', 'documents'] as $module) {
            TenantModule::query()->create([
                'tenant_id' => $tenant->id,
                'module' => $module,
                'is_enabled' => true,
            ]);
        }

        return ['tenant' => $tenant, 'company' => $company, 'second' => $second, 'user' => $user];
    }

    public function test_company_application_activation_is_independent_but_capped_by_tenant(): void
    {
        ['tenant' => $tenant, 'company' => $company] = $this->makeTenant();

        /** @var CompanyApplicationService $applications */
        $applications = app(CompanyApplicationService::class);

        $accounting = $applications->setEnabled($tenant, $company, 'accounting', true);
        $applications->setEnabled($tenant, $company, 'documents', false);

        $this->assertTrue($accounting->is_enabled);
        $this->assertTrue($applications->isEnabled($tenant, $company, 'accounting'));
        $this->assertFalse($applications->isEnabled($tenant, $company, 'documents'));

        $this->assertDatabaseHas('company_modules', [
            'company_id' => $company->id,
            'module' => 'accounting',
            'is_enabled' => true,
        ], 'central');

    }
}
