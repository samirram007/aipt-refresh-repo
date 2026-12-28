<?php

namespace Tests\Feature;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Models\TenantDomain;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TenantRegistrationTest extends TestCase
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

    public function test_registration_creates_tenant_database_migrations_and_domain(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Jane Owner',
            'email' => 'jane@example.test',
            'password' => 'secret123',
            'passwordConfirmation' => 'secret123',
            'tenantName' => 'Acme Corp',
            'tenantSlug' => 'acme-corp',
            'fiscalYear' => 2026,
        ])->assertStatus(201);

        $payload = $response->json();

        $this->assertNotEmpty($payload['token']);
        $this->assertSame('acme-corp.localhost', $payload['domain']);
        $this->assertSame('http://acme-corp.localhost', $payload['domainUrl']);
        $this->assertSame('tenant_acme_corp', $payload['database']);
        $this->assertSame('Acme Corp', $payload['tenant']['name']);
        $this->assertSame('tenant_acme_corp', $payload['tenant']['tenantDatabase']);
        $this->assertSame('acme-corp.localhost', $payload['tenant']['domain']);
        $this->assertSame('Jane Owner', $payload['user']['name']);
        $this->assertArrayNotHasKey('company_id', $payload['user']);
        $this->assertArrayNotHasKey('tenant_database', $payload['tenant']);

        $tenant = Company::query()->where('slug', 'acme-corp')->firstOrFail();
        $this->assertSame('active', $tenant->status);
        $this->assertSame('tenant_acme_corp', $tenant->tenant_database);
        $this->assertSame('public', $tenant->schema_name);
        $this->assertSame('acme-corp', $tenant->subdomain);
        $this->assertSame(2026, $tenant->fiscal_year);

        $domain = TenantDomain::query()->where('tenant_id', $tenant->id)->firstOrFail();
        $this->assertSame('acme-corp.localhost', $domain->domain);
        $this->assertTrue($domain->is_primary);

        $company = PlatformCompany::query()->where('company_id', $tenant->id)->firstOrFail();
        $this->assertSame('Acme Corp', $company->name);

        $modules = CompanyModule::query()->where('company_id', $company->id)->pluck('module')->all();
        $this->assertContains('documents', $modules);

        // Tenant database has master, fiscal and document tables plus the default fiscal year.
        $this->assertTrue(Schema::connection('tenant')->hasTable('documents'));
        $this->assertTrue(Schema::connection('tenant')->hasTable('document_users'));
        $this->assertTrue(Schema::connection('tenant')->hasTable('stock_units'));
        $this->assertTrue(Schema::connection('tenant')->hasTable('jobs'));
        $this->assertTrue(Schema::connection('tenant')->hasTable('job_batches'));
        $this->assertTrue(Schema::connection('tenant')->hasTable('failed_jobs'));
        $this->assertTrue(Schema::connection('tenant')->hasTable('fiscal_years'));
        $this->assertSame(1, DB::connection('tenant')->table('fiscal_years')->where('company_id', $company->id)->count());
    }

    public function test_registration_rejects_duplicate_slug_and_domain(): void
    {
        $payload = [
            'name' => 'Jane Owner',
            'email' => 'jane@example.test',
            'password' => 'secret123',
            'passwordConfirmation' => 'secret123',
            'tenantName' => 'Acme Corp',
            'tenantSlug' => 'acme-corp',
            'fiscalYear' => 2026,
        ];

        $this->postJson('/api/v1/auth/register', $payload)->assertStatus(201);

        $this->postJson('/api/v1/auth/register', array_merge($payload, [
            'email' => 'other@example.test',
        ]))->assertStatus(422)->assertJsonValidationErrors(['tenantSlug']);

        $this->postJson('/api/v1/auth/register', array_merge($payload, [
            'email' => 'third@example.test',
            'tenantSlug' => 'other-corp',
            'domain' => 'acme-corp.localhost',
        ]))->assertStatus(422)->assertJsonValidationErrors(['domain']);
    }

    public function test_login_and_me_return_camel_case_payloads(): void
    {
        $this->postJson('/api/v1/auth/register', [
            'name' => 'Jane Owner',
            'email' => 'jane@example.test',
            'password' => 'secret123',
            'passwordConfirmation' => 'secret123',
            'tenantName' => 'Acme Corp',
            'tenantSlug' => 'acme-corp',
            'fiscalYear' => 2026,
        ])->assertStatus(201);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'jane@example.test',
            'password' => 'secret123',
        ])->assertStatus(200)->json();

        $this->assertNotEmpty($login['token']);
        $this->assertSame('Acme Corp', $login['tenant']['name']);
        $this->assertArrayHasKey('fiscalYear', $login['tenant']);
        $this->assertArrayHasKey('tenantDatabase', $login['tenant']);
        $this->assertArrayNotHasKey('fiscal_year', $login['tenant']);
    }
}
