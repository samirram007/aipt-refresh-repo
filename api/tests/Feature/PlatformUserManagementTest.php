<?php

namespace Tests\Feature;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Company\Models\FiscalYearRegistry;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use App\Modules\CentralModule\v1\Platform\Models\TenantDomain;
use App\Modules\TenantModules\v1\User\Models\User;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class PlatformUserManagementTest extends TestCase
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

    private function createAdmin(string $email = 'root@platform.test'): array
    {
        $admin = PlatformUser::query()->create([
            'name' => 'Root Admin',
            'email' => $email,
            'role' => 'admin',
            'password' => 'secret123',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $token = $this->postJson('/api/v1/platform/auth/login', [
            'email' => $email,
            'password' => 'secret123',
        ])->assertStatus(200)->json('token');

        return [$admin, $token];
    }

    private function createTenant(): array
    {
        $organization = Company::query()->create([
            'name' => 'Acme Corp',
            'slug' => 'acme-corp',
            'subdomain' => 'acme-corp',
            'schema_name' => 'public',
            'tenant_database' => 'tenant_acme_corp',
            'plan' => 'starter',
            'status' => 'active',
            'fiscal_year' => 2026,
            'owner_name' => 'Jane Owner',
            'owner_email' => 'jane@acme.test',
        ]);

        $domain = TenantDomain::query()->create([
            'tenant_id' => $organization->id,
            'domain' => 'acme-corp.localhost',
            'is_primary' => true,
            'status' => 'active',
            'verified_at' => now(),
        ]);

        $company = PlatformCompany::query()->create([
            'company_id' => $organization->id,
            'name' => 'Acme Corp',
            'code' => 'ACME',
            'currency' => 'USD',
            'is_active' => true,
        ]);

        FiscalYearRegistry::query()->create([
            'tenant_id' => $organization->id,
            'company_id' => $company->id,
            'name' => 'FY 2026',
            'schema_name' => 'fy_2026_27',
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'status' => 'open',
            'is_active' => true,
        ]);

        CompanyModule::query()->create([
            'tenant_id' => $organization->id,
            'company_id' => $company->id,
            'module' => 'crm',
            'is_enabled' => true,
        ]);

        User::query()->create([
            'company_id' => $organization->id,
            'name' => 'Jane Owner',
            'email' => 'jane@acme.test',
            'password' => 'secret123',
            'role' => 'admin',
        ]);

        return [$organization, $domain, $company];
    }

    public function test_platform_user_can_view_dashboard_and_manage_tenants(): void
    {
        [, $token] = $this->createAdmin();
        [$organization, $domain] = $this->createTenant();

        $dashboard = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/platform/admin/dashboard')
            ->assertStatus(200)
            ->json();

        $this->assertSame(1, $dashboard['data']['stats']['companiesTotal']);
        $this->assertSame(1, $dashboard['data']['stats']['companiesActive']);
        $this->assertSame(1, $dashboard['data']['stats']['domainsTotal']);
        $this->assertSame(1, $dashboard['data']['stats']['companiesTotal']);
        $this->assertSame(1, $dashboard['data']['stats']['modulesEnabled']);
        $this->assertSame(1, $dashboard['data']['stats']['fiscalYearsTotal']);
        $this->assertSame(1, $dashboard['data']['stats']['fiscalYearsOpen']);
        $this->assertSame(1, $dashboard['data']['stats']['platformAdminsTotal']);
        $this->assertSame('Acme Corp', $dashboard['data']['recentCompanies'][0]['name']);
        $this->assertSame('acme-corp.localhost', $dashboard['data']['recentCompanies'][0]['primaryDomain']);
        $this->assertArrayNotHasKey('primary_domain', $dashboard['data']['recentCompanies'][0]);

        $list = $this->getJson('/api/v1/platform/admin/companies?search=acme&status=active&perPage=10')
            ->assertStatus(200)
            ->json();

        $this->assertCount(1, $list['data']);
        $this->assertSame($organization->id, $list['data'][0]['id']);
        $this->assertSame('tenant_acme_corp', $list['data'][0]['tenantDatabase']);
        $this->assertSame(1, $list['meta']['total']);
        $this->assertSame(1, $list['meta']['currentPage']);
        $this->assertArrayNotHasKey('current_page', $list['meta']);

        $detail = $this->getJson("/api/v1/platform/admin/companies/{$organization->id}")
            ->assertStatus(200)
            ->json('data');

        $this->assertSame('acme-corp.localhost', $detail['primaryDomain']);
        $this->assertCount(1, $detail['domains']);
        $this->assertSame($domain->id, $detail['domains'][0]['id']);
        $this->assertTrue($detail['domains'][0]['isPrimary']);
        $this->assertCount(1, $detail['companies']);
        $this->assertSame('ACME', $detail['companies'][0]['code']);
        $this->assertCount(1, $detail['companies'][0]['fiscalYears']);
        $this->assertSame('FY 2026', $detail['companies'][0]['fiscalYears'][0]['name']);
        $this->assertSame('open', $detail['companies'][0]['fiscalYears'][0]['status']);
        $this->assertSame([], $detail['settings']);
        $this->assertCount(1, $detail['tenantUsers']);
        $this->assertSame('jane@acme.test', $detail['tenantUsers'][0]['email']);
        $crmModule = collect($detail['modules'])->firstWhere('key', 'crm');
        $this->assertTrue($crmModule['enabled']);
        $this->assertSame('CRM', $crmModule['label']);
        $documentsModule = collect($detail['modules'])->firstWhere('key', 'documents');
        $this->assertFalse($documentsModule['enabled']);

        $updated = $this->patchJson("/api/v1/platform/admin/companies/{$organization->id}", [
            'plan' => 'professional',
            'status' => 'suspended',
            'fiscalYear' => 2027,
            'ownerName' => 'Updated Owner',
        ])->assertStatus(200)->json('data');

        $this->assertSame('professional', $updated['plan']);
        $this->assertSame('suspended', $updated['status']);
        $this->assertSame(2027, $updated['fiscalYear']);
        $this->assertSame('Updated Owner', $updated['ownerName']);

        $savedSettings = $this->patchJson("/api/v1/platform/admin/companies/{$organization->id}", [
            'settings' => [
                'timezone' => 'Europe/Berlin',
                'locale' => 'de-DE',
                'invoiceFooter' => 'Acme GmbH',
                'unknownKey' => 'ignored',
            ],
        ])->assertStatus(200)->json('data');

        $this->assertSame('Europe/Berlin', $savedSettings['settings']['timezone']);
        $this->assertSame('de-DE', $savedSettings['settings']['locale']);
        $this->assertSame('Acme GmbH', $savedSettings['settings']['invoiceFooter']);
        $this->assertArrayNotHasKey('unknownKey', $savedSettings['settings']);

        $newDomain = $this->postJson("/api/v1/platform/admin/companies/{$organization->id}/domains", [
            'domain' => 'portal.acme.test',
        ])->assertStatus(201)->json('data');

        $this->assertSame('portal.acme.test', $newDomain['domain']);
        $this->assertFalse($newDomain['isPrimary']);

        $this->deleteJson("/api/v1/platform/admin/companies/{$organization->id}/domains/{$domain->id}")
            ->assertStatus(422);

        $this->deleteJson("/api/v1/platform/admin/companies/{$organization->id}/domains/{$newDomain['id']}")
            ->assertStatus(200);

        $company = $this->postJson("/api/v1/platform/admin/companies/{$organization->id}/sub-companies", [
            'name' => 'Acme West',
            'code' => 'west',
            'currency' => 'EUR',
        ])->assertStatus(201)->json('data');

        $this->assertSame('WEST', $company['code']);
        $this->assertSame('EUR', $company['currency']);
        $this->assertTrue($company['isActive']);

        $this->postJson("/api/v1/platform/admin/companies/{$organization->id}/sub-companies", [
            'name' => 'Duplicate',
            'code' => 'WEST',
        ])->assertStatus(422);

        $updatedCompany = $this->patchJson(
            "/api/v1/platform/admin/companies/{$organization->id}/sub-companies/{$company['id']}",
            ['name' => 'Acme West Ltd', 'isActive' => false],
        )->assertStatus(200)->json('data');

        $this->assertSame('Acme West Ltd', $updatedCompany['name']);
        $this->assertFalse($updatedCompany['isActive']);

        $this->deleteJson("/api/v1/platform/admin/companies/{$organization->id}/sub-companies/{$company['id']}")
            ->assertStatus(200);

        $this->assertNull(PlatformCompany::query()->find($company['id']));

        $this->deleteJson("/api/v1/platform/admin/companies/{$organization->id}/sub-companies/{$company['id']}")
            ->assertStatus(404);

        $module = $this->patchJson("/api/v1/platform/admin/companies/{$organization->id}/modules/documents", [
            'isEnabled' => true,
        ])->assertStatus(200)->json('data');

        $this->assertSame('documents', $module['key']);
        $this->assertTrue($module['enabled']);

        $this->getJson('/api/v1/platform/admin/dashboard')->assertStatus(200);
        $this->getJson('/api/v1/platform/admin/dashboard')->assertOk();
    }

    public function test_platform_user_creates_a_tenant_and_manages_fiscal_years(): void
    {
        [, $token] = $this->createAdmin();

        $created = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/platform/admin/companies', [
                'name' => 'New Tenant',
                'slug' => 'new-tenant',
                'plan' => 'business',
                'fiscalYear' => 2026,
                'ownerName' => 'Owner One',
                'ownerEmail' => 'owner@new-tenant.test',
                'ownerPassword' => 'Password123!',
            ])
            ->assertStatus(201)
            ->json('data');

        $this->assertSame('New Tenant', $created['name']);
        $this->assertSame('new-tenant', $created['slug']);
        $this->assertSame('active', $created['status']);
        $this->assertCount(1, $created['companies']);
        $this->assertCount(1, $created['domains']);
        $this->assertCount(1, $created['companies'][0]['fiscalYears']);

        $owner = User::query()->where('email', 'owner@new-tenant.test')->first();
        $this->assertNotNull($owner);
        $this->assertSame($created['id'], $owner->company_id);

        $this->postJson('/api/v1/platform/admin/companies', [
            'name' => 'Duplicate',
            'slug' => 'new-tenant',
            'ownerName' => 'Other Owner',
            'ownerEmail' => 'other@new-tenant.test',
        ])->assertStatus(422);

        $subCompanyId = $created['companies'][0]['id'];
        $basePath = "/api/v1/platform/admin/companies/{$created['id']}/sub-companies/{$subCompanyId}";

        $fiscalYear = $this->postJson($basePath.'/fiscal-years', ['year' => 2027])
            ->assertStatus(201)
            ->json('data');

        $this->assertSame('FY 2027', $fiscalYear['name']);
        $this->assertSame('open', $fiscalYear['status']);
        $this->assertTrue($fiscalYear['isActive']);

        $this->postJson($basePath.'/fiscal-years', ['year' => 2027])->assertStatus(422);

        $closed = $this->patchJson($basePath."/fiscal-years/{$fiscalYear['id']}", [
            'status' => 'closed',
            'isActive' => false,
        ])->assertStatus(200)->json('data');

        $this->assertSame('closed', $closed['status']);
        $this->assertFalse($closed['isActive']);

        $this->patchJson($basePath.'/fiscal-years/unknown-id', ['status' => 'open'])->assertStatus(404);

        $this->deleteJson("/api/v1/platform/admin/companies/{$created['id']}")
            ->assertStatus(200);

        $this->assertNull(Company::query()->find($created['id']));
        $this->assertNull(User::query()->where('email', 'owner@new-tenant.test')->first());
        $this->assertSame(0, PlatformCompany::query()->where('company_id', $created['id'])->count());
    }

    public function test_platform_user_requires_authentication_and_manages_admins(): void
    {
        $this->getJson('/api/v1/platform/admin/dashboard')->assertStatus(401);

        [$root, $token] = $this->createAdmin();

        $admins = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/platform/admin/admins')
            ->assertStatus(200)
            ->json('data');

        $this->assertCount(1, $admins);
        $this->assertSame('root@platform.test', $admins[0]['email']);
        $this->assertSame('admin', $admins[0]['role']);
        $this->assertTrue($admins[0]['isActive']);
        $this->assertArrayHasKey('createdAt', $admins[0]);
        $this->assertArrayNotHasKey('is_active', $admins[0]);

        $created = $this->postJson('/api/v1/platform/admin/admins', [
            'name' => 'Platform Developer',
            'email' => 'developer@platform.test',
            'role' => 'developer',
            'password' => 'secret123',
        ])->assertStatus(201)->json('data');

        $this->assertSame('developer@platform.test', $created['email']);
        $this->assertSame('developer', $created['role']);
        $this->assertTrue($created['isActive']);

        $this->postJson('/api/v1/platform/admin/admins', [
            'name' => 'Duplicate',
            'email' => 'developer@platform.test',
            'password' => 'secret123',
        ])->assertStatus(422);

        $updated = $this->patchJson("/api/v1/platform/admin/admins/{$created['id']}", [
            'name' => 'Renamed Admin',
            'isActive' => false,
        ])->assertStatus(200)->json('data');

        $this->assertSame('Renamed Admin', $updated['name']);
        $this->assertFalse($updated['isActive']);

        $this->patchJson("/api/v1/platform/admin/admins/{$root->id}", [
            'isActive' => false,
        ])->assertStatus(422);

        $this->patchJson("/api/v1/platform/admin/admins/{$root->id}", [
            'role' => 'developer',
        ])->assertStatus(422);

        $this->assertSame('admin', $root->fresh()->role);
    }

    public function test_central_data_is_read_only_for_maintainers_and_writable_for_developers(): void
    {
        [$organization] = $this->createTenant();

        PlatformUser::query()->create([
            'name' => 'Platform Maintainer',
            'email' => 'maintainer@platform.test',
            'role' => 'maintainer',
            'password' => 'secret123',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        PlatformUser::query()->create([
            'name' => 'Platform Developer',
            'email' => 'developer@platform.test',
            'role' => 'developer',
            'password' => 'secret123',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $maintainerToken = $this->postJson('/api/v1/platform/auth/login', [
            'email' => 'maintainer@platform.test',
            'password' => 'secret123',
        ])->assertStatus(200)->json('token');

        $this->withHeader('Authorization', 'Bearer '.$maintainerToken)
            ->getJson('/api/v1/platform/admin/companies')
            ->assertStatus(200);

        $this->patchJson("/api/v1/platform/admin/companies/{$organization->id}", ['plan' => 'blocked'])
            ->assertStatus(403);

        $this->postJson('/api/v1/platform/admin/admins', [
            'name' => 'Blocked',
            'email' => 'blocked@platform.test',
            'password' => 'secret123',
        ])->assertStatus(403);

        $developerToken = $this->postJson('/api/v1/platform/auth/login', [
            'email' => 'developer@platform.test',
            'password' => 'secret123',
        ])->assertStatus(200)->json('token');

        $this->withHeader('Authorization', 'Bearer '.$developerToken)
            ->patchJson("/api/v1/platform/admin/companies/{$organization->id}", ['plan' => 'developer-plan'])
            ->assertStatus(200);

        $this->postJson('/api/v1/platform/admin/admins', [
            'name' => 'Second Developer',
            'email' => 'second-developer@platform.test',
            'role' => 'developer',
            'password' => 'secret123',
        ])->assertStatus(201);

        $this->postJson('/api/v1/platform/admin/admins', [
            'name' => 'Escalated',
            'email' => 'escalated@platform.test',
            'role' => 'admin',
            'password' => 'secret123',
        ])->assertStatus(403);
    }

    public function test_non_admin_platform_user_cannot_manage_platform_users(): void
    {
        PlatformUser::query()->create([
            'name' => 'Platform Maintainer',
            'email' => 'maintainer@platform.test',
            'role' => 'maintainer',
            'password' => 'secret123',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $token = $this->postJson('/api/v1/platform/auth/login', [
            'email' => 'maintainer@platform.test',
            'password' => 'secret123',
        ])->assertStatus(200)->json('token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/platform/admin/admins')
            ->assertStatus(200);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/platform/admin/admins', [
                'name' => 'Intruder',
                'email' => 'intruder@platform.test',
                'password' => 'secret123',
            ])
            ->assertStatus(403);
    }
}
