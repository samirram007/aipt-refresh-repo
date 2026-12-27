<?php

namespace Tests\Feature;

use App\Http\Middleware\ResolveTenant;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Company\Models\CompanyUser;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use App\Modules\CentralModule\v1\Platform\Models\TenantDomain;
use App\Modules\CentralModule\v1\Platform\Models\TenantModule;
use App\Modules\CentralModule\v1\Platform\Services\CompanyAccessService;
use App\Modules\CentralModule\v1\Platform\Services\CompanyApplicationService;
use App\Modules\TenantModules\v1\User\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class CompanyScopeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('migrate', ['--database' => 'central', '--path' => 'database/migrations', '--force' => true]);
    }

    /**
     * @return array{organization: Organization, company: PlatformCompany, second: PlatformCompany, user: User}
     */
    private function makeTenant(): array
    {
        $organization = Company::query()->create([
            'name' => 'Acme Corp '.Str::upper(Str::random(4)),
            'slug' => 'acme-'.Str::lower(Str::random(5)),
            'subdomain' => 'acme-'.Str::lower(Str::random(5)),
            'schema_name' => 'public',
            'tenant_database' => 'tenant_acme',
            'status' => 'active',
            'fiscal_year' => 2026,
        ]);

        $company = PlatformCompany::query()->create([
            'company_id' => $organization->id,
            'name' => 'Acme East',
            'code' => 'EAST',
            'currency' => 'USD',
            'is_active' => true,
        ]);

        $second = PlatformCompany::query()->create([
            'company_id' => $organization->id,
            'name' => 'Acme West',
            'code' => 'WEST',
            'currency' => 'USD',
            'is_active' => true,
        ]);

        $user = User::query()->create([
            'name' => 'Tenant User',
            'email' => Str::lower(Str::random(8)).'@example.test',
            'password' => 'secret123',
            'company_id' => $organization->id,
            'role' => 'admin',
        ]);

        foreach (['crm', 'erp'] as $module) {
            TenantModule::query()->create([
                'company_id' => $organization->id,
                'module' => $module,
                'is_enabled' => true,
            ]);
        }

        return ['organization' => $organization, 'company' => $company, 'second' => $second, 'user' => $user];
    }

    public function test_company_domain_resolves_the_company_on_the_request(): void
    {
        ['organization' => $organization, 'company' => $company] = $this->makeTenant();

        TenantDomain::query()->create([
            'tenant_id' => $organization->id,
            'company_id' => $company->id,
            'domain' => 'east.acme.test',
            'is_primary' => true,
            'status' => 'active',
        ]);

        $request = Request::create('http://east.acme.test/api/v1/ping');

        (new ResolveTenant)->handle($request, fn (Request $resolved) => response('ok'));

        $this->assertSame($organization->id, $request->attributes->get('tenant')?->id);
        $this->assertSame($company->id, $request->attributes->get('tenant_company')?->id);
    }

    public function test_company_access_is_enforced_when_grants_exist(): void
    {
        ['organization' => $organization, 'company' => $company, 'second' => $second, 'user' => $user] = $this->makeTenant();

        /** @var CompanyAccessService $access */
        $access = app(CompanyAccessService::class);

        // Before any grant, the tenant user keeps tenant-wide access.
        $this->assertCount(2, $access->companiesForUser($organization, $user->id));
        $this->assertSame($company->id, $access->resolveCompany($organization, $company->id, $user->id)?->id);

        $access->grant($organization, $company, $user->id, ['is_default' => true]);

        $this->assertCount(1, $access->companiesForUser($organization, $user->id));
        $this->assertSame($company->id, $access->resolveCompany($organization, null, $user->id)?->id);
        $this->assertSame($company->id, $access->resolveCompany($organization, $company->id, $user->id)?->id);

        try {
            $access->resolveCompany($organization, $second->id, $user->id);
            $this->fail('Access to an ungranted company was allowed.');
        } catch (HttpException $exception) {
            $this->assertSame(403, $exception->getStatusCode());
        }

        $access->grant($organization, $second, $user->id);
        $this->assertCount(2, $access->companiesForUser($organization, $user->id));

        $this->assertTrue($access->revoke($organization, $second, $user->id));
        $this->assertCount(1, $access->companiesForUser($organization, $user->id));
    }

    public function test_company_application_activation_is_independent_but_capped_by_tenant(): void
    {
        ['organization' => $organization, 'company' => $company] = $this->makeTenant();

        /** @var CompanyApplicationService $applications */
        $applications = app(CompanyApplicationService::class);

        $crm = $applications->setEnabled($organization, $company, 'crm', true);
        $applications->setEnabled($organization, $company, 'erp', false);

        $this->assertTrue($crm->is_enabled);
        $this->assertTrue($applications->isEnabled($organization, $company, 'crm'));
        $this->assertFalse($applications->isEnabled($organization, $company, 'erp'));

        $this->assertDatabaseHas('company_modules', [
            'company_id' => $company->id,
            'module' => 'crm',
            'is_enabled' => true,
        ], 'central');

    }

    public function test_platform_user_manages_company_users_and_applications(): void
    {
        ['organization' => $organization, 'company' => $company, 'user' => $user] = $this->makeTenant();

        PlatformUser::query()->create([
            'name' => 'Platform Root',
            'email' => 'root@platform.test',
            'password' => 'secret123',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $token = $this->postJson('/api/v1/platform/auth/login', [
            'email' => 'root@platform.test',
            'password' => 'secret123',
        ])->assertStatus(200)->json('token');

        $headers = ['Authorization' => 'Bearer '.$token];

        $this->withHeaders($headers)
            ->getJson("/api/v1/platform/admin/companies/{$organization->id}/sub-companies/{$company->id}/users")
            ->assertStatus(200)
            ->assertJsonCount(0, 'data');

        $created = $this->withHeaders($headers)
            ->postJson("/api/v1/platform/admin/companies/{$organization->id}/sub-companies/{$company->id}/users", [
                'user_id' => $user->id,
                'role' => 'manager',
                'isDefault' => true,
            ])
            ->assertStatus(201)
            ->json('data');

        $this->assertSame($user->id, $created['userId']);
        $this->assertSame('manager', $created['role']);
        $this->assertDatabaseHas('company_users', [
            'company_id' => $company->id,
            'user_id' => $user->id,
            'role' => 'manager',
        ], 'central');

        $this->withHeaders($headers)
            ->getJson("/api/v1/platform/admin/companies/{$organization->id}/sub-companies/{$company->id}/users")
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $modules = $this->withHeaders($headers)
            ->getJson("/api/v1/platform/admin/companies/{$organization->id}/sub-companies/{$company->id}/modules")
            ->assertStatus(200)
            ->json('data');

        $crm = collect($modules)->firstWhere('module', 'crm');
        $this->assertTrue($crm['effectiveEnabled']);

        $this->withHeaders($headers)
            ->patchJson("/api/v1/platform/admin/companies/{$organization->id}/sub-companies/{$company->id}/modules/erp", [
                'isEnabled' => false,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.isEnabled', false);

        $this->withHeaders($headers)
            ->deleteJson("/api/v1/platform/admin/companies/{$organization->id}/sub-companies/{$company->id}/users/{$user->id}")
            ->assertStatus(200);

        $this->assertSame(0, CompanyUser::query()->where('company_id', $company->id)->count());
        $this->assertSame(1, CompanyModule::query()->where('company_id', $company->id)->count());
    }

    public function test_platform_user_rejects_a_user_from_another_tenant(): void
    {
        ['organization' => $organization, 'company' => $company] = $this->makeTenant();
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
            ->postJson("/api/v1/platform/admin/companies/{$organization->id}/sub-companies/{$company->id}/users", [
                'user_id' => $otherUser->id,
            ])
            ->assertStatus(422);
    }
}
