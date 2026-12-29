<?php

namespace Tests\Feature;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Platform\Models\PlatformCompany;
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
        $this->assertNull($payload['database']);
        $this->assertSame('Acme Corp', $payload['tenant']['name']);
        $this->assertArrayNotHasKey('tenant_database', $payload['tenant']);
        $this->assertSame('acme-corp.localhost', $payload['tenant']['domain']);
        $this->assertSame('Jane Owner', $payload['user']['name']);
        $this->assertArrayNotHasKey('company_id', $payload['user']);
        $this->assertArrayNotHasKey('tenant_database', $payload['tenant']);

        $tenant = Company::query()->where('slug', 'acme-corp')->firstOrFail();
        $this->assertSame('active', $tenant->status);
        $this->assertNull($tenant->tenant_database);
        $this->assertSame('public', $tenant->schema_name);
        $this->assertSame('acme-corp', $tenant->subdomain);
        $this->assertNull($tenant->fiscal_year);
        $this->assertSame('Jane Owner', $tenant->owner_name);
        $this->assertSame('jane@example.test', $tenant->owner_email);

        // Registration provisions the tenant root and owner only. A company
        // (with its own database and opening fiscal year) is created later
        // from the tenant dashboard.
        $this->assertNull(
            PlatformCompany::query()->where('company_id', $tenant->id)->first()
        );

        // No tenant database is provisioned at registration time.
        $this->assertFalse(Schema::connection('tenant')->hasTable('documents'));
        $this->assertFalse(Schema::connection('tenant')->hasTable('fiscal_years'));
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
