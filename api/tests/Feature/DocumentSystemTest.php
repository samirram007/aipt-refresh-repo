<?php

namespace Tests\Feature;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\TenantModules\v1\User\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class DocumentSystemTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->createCentralTables();
        $this->createTenantTables();
    }

    private function createCentralTables(): void
    {
        Schema::connection('central')->create('companies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('subdomain')->nullable()->unique();
            $table->string('schema_name')->nullable();
            $table->string('tenant_database')->nullable();
            $table->string('plan')->default('starter');
            $table->string('status')->default('active');
            $table->integer('fiscal_year')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('owner_email')->nullable();
            $table->json('settings')->nullable();
            $table->json('limits')->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::connection('central')->create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password')->nullable();
            $table->uuid('company_id')->nullable();
            $table->string('role')->default('admin');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::connection('central')->create('platform_companies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->string('name');
            $table->string('code');
            $table->string('currency', 3)->default('USD');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::connection('central')->create('tenant_domains', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->string('domain')->unique();
            $table->boolean('is_primary')->default(false);
            $table->string('status')->default('active');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    private function createTenantTables(): void
    {
        Schema::connection('tenant')->create('documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->string('title');
            $table->longText('content')->nullable();
            $table->uuid('owner_id')->index();
            $table->uuid('company_id')->nullable();
            $table->uuid('branch_id')->nullable();
            $table->uuid('fiscal_year_id')->nullable();
            $table->uuid('voucher_id')->nullable();
            $table->string('document_type', 100)->default('general');
            $table->string('document_status', 100)->default('draft');
            $table->string('link', 2048)->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('mime_type', 191)->nullable();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::connection('tenant')->create('document_users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('document_id')->index();
            $table->uuid('user_id')->index();
            $table->string('access_level', 20)->default('view');
            $table->uuid('created_by')->nullable();
            $table->timestamps();
            $table->unique(['document_id', 'user_id']);
        });
    }

    /**
     * @return array{0: Organization, 1: User, 2: User}
     */
    private function makeTenant(string $role = 'admin'): array
    {
        $slug = 'acme-'.Str::lower(Str::random(5));

        $organization = Company::query()->create([
            'name' => 'Acme Ltd',
            'slug' => $slug,
            'subdomain' => $slug,
            'schema_name' => 'public',
            'tenant_database' => 'tenant_'.$slug,
            'status' => 'active',
            'fiscal_year' => 2026,
        ]);

        $admin = User::query()->create([
            'name' => 'Admin User',
            'email' => Str::lower(Str::random(6)).'@example.test',
            'password' => bcrypt('password'),
            'company_id' => $organization->id,
            'role' => $role,
        ]);

        $other = User::query()->create([
            'name' => 'Sales User',
            'email' => Str::lower(Str::random(6)).'@example.test',
            'password' => bcrypt('password'),
            'company_id' => $organization->id,
            'role' => 'sales_rep',
        ]);

        return [$organization, $admin, $other];
    }

    public function test_can_create_list_update_and_delete_document_with_camel_case(): void
    {
        [$organization, $admin] = $this->makeTenant();
        $this->actingAs($admin, 'jwt');

        $create = $this->postJson('/api/v1/documents', [
            'title' => 'Signed Contract',
            'content' => 'Contract body',
            'documentType' => 'contract',
            'link' => 'https://example.test/contract',
        ])->assertStatus(201);

        $data = $create->json('data');
        $this->assertSame('Signed Contract', $data['title']);
        $this->assertSame('contract', $data['documentType']);
        $this->assertSame('draft', $data['documentStatus']);
        $this->assertSame((string) $admin->id, $data['ownerId']);
        $this->assertArrayHasKey('createdAt', $data);
        $this->assertArrayNotHasKey('document_type', $data);

        $list = $this->getJson('/api/v1/documents?search=Signed&sortBy=createdAt&sortDir=desc&page=1&perPage=10')
            ->assertStatus(200)
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('meta.currentPage', 1)
            ->assertJsonPath('data.0.id', $data['id'])
            ->json();

        $this->assertArrayNotHasKey('current_page', $list['meta']);

        $this->patchJson('/api/v1/documents/'.$data['id'], [
            'title' => 'Signed Contract v2',
            'documentType' => 'invoice',
        ])->assertStatus(200)
            ->assertJsonPath('data.title', 'Signed Contract v2')
            ->assertJsonPath('data.documentType', 'invoice');

        $this->deleteJson('/api/v1/documents/'.$data['id'])
            ->assertStatus(200)
            ->assertJsonPath('status', true);

        $this->getJson('/api/v1/documents/'.$data['id'])->assertStatus(404);

        $this->assertSame(1, DB::connection('tenant')->table('documents')->where('id', $data['id'])->where('tenant_id', $organization->id)->count());
    }

    public function test_validation_errors_use_camel_case_keys(): void
    {
        [, $admin] = $this->makeTenant();
        $this->actingAs($admin, 'jwt');

        $response = $this->postJson('/api/v1/documents', [
            'title' => '',
            'documentType' => 'not-a-type',
        ])->assertStatus(422);

        $response->assertJsonValidationErrors(['title', 'documentType']);
        $errors = $response->json('errors');
        $this->assertArrayHasKey('documentType', $errors);
        $this->assertArrayNotHasKey('document_type', $errors);
    }

    public function test_file_upload_and_download(): void
    {
        [, $admin] = $this->makeTenant();
        $this->actingAs($admin, 'jwt');

        $file = UploadedFile::fake()->create('report.pdf', 25, 'application/pdf');

        $response = $this->post('/api/v1/documents', [
            'title' => 'Monthly Report',
            'documentType' => 'report',
            'file' => $file,
        ], ['Accept' => 'application/json'])->assertStatus(201);

        $data = $response->json('data');
        $this->assertTrue($data['hasFile']);
        $this->assertSame('report.pdf', $data['fileName']);
        $this->assertNotNull($data['downloadUrl']);

        $download = $this->get('/api/v1/documents/'.$data['id'].'/download');
        $download->assertStatus(200);
        $this->assertStringContainsString('report.pdf', (string) $download->headers->get('content-disposition'));

        $replacement = UploadedFile::fake()->create('report-v2.pdf', 12, 'application/pdf');
        $uploaded = $this->post('/api/v1/documents/'.$data['id'].'/file', [
            'file' => $replacement,
        ], ['Accept' => 'application/json'])->assertStatus(200);

        $this->assertSame('report-v2.pdf', $uploaded->json('data.fileName'));
    }

    public function test_status_workflow_rejects_invalid_transitions(): void
    {
        [, $admin] = $this->makeTenant();
        $this->actingAs($admin, 'jwt');

        $id = $this->postJson('/api/v1/documents', ['title' => 'Policy'])->json('data.id');

        $this->patchJson('/api/v1/documents/'.$id.'/status', ['documentStatus' => 'published'])
            ->assertStatus(422);

        $this->patchJson('/api/v1/documents/'.$id.'/status', ['documentStatus' => 'in_review'])
            ->assertStatus(200)
            ->assertJsonPath('data.documentStatus', 'in_review');

        $this->patchJson('/api/v1/documents/'.$id.'/status', ['documentStatus' => 'approved'])
            ->assertStatus(200)
            ->assertJsonPath('data.documentStatus', 'approved');

        $meta = $this->getJson('/api/v1/documents/meta')->assertStatus(200)->json('data');
        $this->assertArrayHasKey('types', $meta);
        $this->assertArrayHasKey('statuses', $meta);
        $this->assertArrayHasKey('transitions', $meta);
    }

    public function test_sharing_controls_visibility_and_edit_access(): void
    {
        [$organization, $admin, $sales] = $this->makeTenant();
        $this->actingAs($admin, 'jwt');

        $id = $this->postJson('/api/v1/documents', ['title' => 'Shared Doc'])->json('data.id');

        // Other user cannot see the document before it is shared.
        $this->actingAs($sales, 'jwt');
        $this->getJson('/api/v1/documents')->assertStatus(200)->assertJsonPath('meta.total', 0);
        $this->getJson('/api/v1/documents/'.$id)->assertStatus(404);

        // Owner shares with view access.
        $this->actingAs($admin, 'jwt');
        $this->postJson('/api/v1/documents/'.$id.'/users', [
            'userId' => $sales->id,
            'accessLevel' => 'view',
        ])->assertStatus(201)
            ->assertJsonPath('data.userId', (string) $sales->id)
            ->assertJsonPath('data.accessLevel', 'view')
            ->assertJsonPath('data.userName', 'Sales User');

        $this->getJson('/api/v1/documents/'.$id.'/users')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // Shared user can view but not edit.
        $this->actingAs($sales, 'jwt');
        $this->getJson('/api/v1/documents/'.$id)->assertStatus(200);
        $this->patchJson('/api/v1/documents/'.$id, ['title' => 'Nope'])->assertStatus(403);

        // Owner upgrades share to edit.
        $this->actingAs($admin, 'jwt');
        $this->patchJson('/api/v1/documents/'.$id.'/users/'.$sales->id, ['accessLevel' => 'edit'])
            ->assertStatus(200)
            ->assertJsonPath('data.accessLevel', 'edit');

        $this->actingAs($sales, 'jwt');
        $this->patchJson('/api/v1/documents/'.$id, ['title' => 'Edited'])->assertStatus(200);
        $this->postJson('/api/v1/documents/'.$id.'/users', [
            'userId' => $admin->id,
        ])->assertStatus(403);

        // Owner removes share; visibility is lost again.
        $this->actingAs($admin, 'jwt');
        $this->deleteJson('/api/v1/documents/'.$id.'/users/'.$sales->id)->assertStatus(200);

        $this->actingAs($sales, 'jwt');
        $this->getJson('/api/v1/documents/'.$id)->assertStatus(404);

        $this->assertSame(0, DB::connection('tenant')->table('document_users')->where('document_id', $id)->where('user_id', $sales->id)->where('tenant_id', $organization->id)->count());
    }

    public function test_tenant_isolation(): void
    {
        [, $admin] = $this->makeTenant();
        $this->actingAs($admin, 'jwt');
        $id = $this->postJson('/api/v1/documents', ['title' => 'Tenant A Doc'])->json('data.id');

        [, $otherAdmin] = $this->makeTenant();
        $this->actingAs($otherAdmin, 'jwt');

        $this->getJson('/api/v1/documents')->assertStatus(200)->assertJsonPath('meta.total', 0);
        $this->getJson('/api/v1/documents/'.$id)->assertStatus(404);
    }
}
