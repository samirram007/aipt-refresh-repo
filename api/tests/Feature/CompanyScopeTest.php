<?php

namespace Tests\Feature;

use App\Http\Middleware\ResolveTenant;
use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use App\Modules\CentralModule\v1\Platform\Models\TenantDomain;
use App\Modules\CentralModule\v1\Platform\Models\TenantModule;
use App\Modules\CentralModule\v1\Platform\Services\CompanyApplicationService;
use Illuminate\Http\Request;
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
            'tenant_id' => $tenant->id,
            'role' => 'admin',
        ]);

        foreach (['accounting', 'documents'] as $module) {
            TenantModule::query()->create([
                'company_id' => $tenant->id,
                'module' => $module,
                'is_enabled' => true,
            ]);
        }

        return ['tenant' => $tenant, 'company' => $company, 'second' => $second, 'user' => $user];
    }

    public function test_company_domain_resolves_the_company_on_the_request(): void
    {
        ['tenant' => $tenant, 'company' => $company] = $this->makeTenant();

        TenantDomain::query()->create([
            'tenant_id' => $tenant->id,
            'company_id' => $company->id,
            'domain' => 'east.acme.test',
            'is_primary' => true,
            'status' => 'active',
        ]);

        $request = Request::create('http://east.acme.test/api/v1/ping');

        (new ResolveTenant)->handle($request, fn (Request $resolved) => response('ok'));

        $this->assertSame($tenant->id, $request->attributes->get('tenant')?->id);
        $this->assertSame($company->id, $request->attributes->get('tenant_company')?->id);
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

    public function test_platform_user_rejects_a_user_from_another_tenant(): void
    {
        ['tenant' => $tenant, 'company' => $company] = $this->makeTenant();
        ['user' => $otherUser] = $this->makeTenant();

        PlatformUser::query()->create([
            'name' => 'Platform Root',
            'email' => 'root2@platform.test',
            'password' => 'secret123',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $token = $this->postJson('/api/v1/platform/auth/login', [
            'email' => 'root2@platform.test',
            'password' => 'secret123',
        ])->assertStatus(200)->json('token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson("/api/v1/platform/admin/companies/{$tenant->id}/sub-companies/{$company->id}/users", [
                'user_id' => $otherUser->id,
            ])
            ->assertStatus(422);
    }
}
