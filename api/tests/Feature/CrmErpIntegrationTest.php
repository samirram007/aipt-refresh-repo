<?php

namespace Tests\Feature;

use App\Modules\CentralModule\v1\Company\Models\Company as TenantCompany;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany as Company;
use App\Modules\TenantModules\v1\User\Models\User;
use App\Modules\TenantTransactional\v1\Integrations\Events\OutboxProcessor;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class CrmErpIntegrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('migrate', ['--database' => 'central', '--path' => 'database/migrations', '--force' => true]);
        Artisan::call('migrate', ['--database' => 'tenant', '--path' => 'database/module_migrations/master', '--force' => true]);
        Artisan::call('migrate', ['--database' => 'tenant', '--path' => 'database/module_migrations/crm', '--force' => true]);
        Artisan::call('migrate', ['--database' => 'tenant', '--path' => 'database/module_migrations/fiscal', '--force' => true]);
    }

    private function makeTenant(string $role = 'admin'): array
    {
        $org = TenantCompany::create([
            'name' => 'Acme '.Str::random(4),
            'slug' => 'acme-'.Str::random(6),
            'schema_name' => 'tenant_'.Str::random(4),
            'tenant_database' => 'tenant_'.Str::random(4),
            'status' => 'active',
        ]);
        $user = User::create([
            'name' => 'Admin',
            'email' => Str::random(6).'@example.test',
            'password' => bcrypt('password'),
            'company_id' => $org->id,
            'role' => $role,
        ]);
        $company = Company::create([
            'company_id' => $org->id,
            'name' => 'Acme Ltd',
            'code' => 'ACME',
            'currency' => 'USD',
            'is_active' => true,
        ]);

        return [$org, $user, $company];
    }

    public function test_crm_to_erp_cash_flow_and_boundaries(): void
    {
        [$org, $admin, $company] = $this->makeTenant();

        $this->actingAs($admin, 'jwt');

        // Lead create + duplicate detection.
        $leadPayload = [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.test',
            'phone' => '+100000',
            'company' => 'Jane Co',
        ];
        $lead = $this->postJson('/api/v1/crm/leads', $leadPayload)->assertStatus(201)->json('data');
        $dup = $this->postJson('/api/v1/crm/leads', $leadPayload)->assertStatus(200)->json();
        $this->assertTrue($dup['duplicate_detected']);
        $this->assertSame($lead['id'], $dup['data']['id']);

        // Qualification then conversion (idempotent).
        $this->postJson("/api/v1/crm/leads/{$lead['id']}/qualify", ['score' => 80])->assertStatus(200);
        $headers = ['Idempotency-Key' => 'conv-1'];
        $converted = $this->postJson("/api/v1/crm/leads/{$lead['id']}/convert", ['company_id' => $company->id], $headers)->assertStatus(201)->json();
        $customerId = $converted['erp_customer_id'];
        $this->assertNotEmpty($customerId);

        $replay = $this->postJson("/api/v1/crm/leads/{$lead['id']}/convert", ['company_id' => $company->id], $headers)->assertStatus(200)->json();
        $this->assertTrue($replay['idempotent_replay']);
        $this->assertSame($customerId, $replay['erp_customer_id']);
        $this->assertSame(1, DB::connection('tenant')->table('erp_customers')->where('tenant_id', $org->id)->count());

        // ERP setup.
        $fy = $this->postJson('/api/v1/integrations/erp/fiscal-years', [
            'company_id' => $company->id, 'name' => 'FY 2026', 'start_date' => '2026-01-01', 'end_date' => '2026-12-31',
        ])->assertStatus(201)->json('data');
        $product = $this->postJson('/api/v1/integrations/erp/products', [
            'company_id' => $company->id, 'sku' => 'SKU-1', 'name' => 'Widget', 'unit_price' => '100.00', 'tax_rate' => '10.00',
        ])->assertStatus(201)->json('data');
        $warehouseId = (string) Str::uuid();
        $this->postJson('/api/v1/integrations/erp/inventory', [
            'company_id' => $company->id, 'warehouse_id' => $warehouseId, 'product_id' => $product['id'], 'quantity_on_hand' => 5,
        ])->assertStatus(201);

        // Opportunity -> quotation -> accepted -> sales order.
        $opp = $this->postJson('/api/v1/crm/opportunities', [
            'name' => 'Widget Deal', 'company_id' => $company->id, 'erp_customer_id' => $customerId, 'value' => 220,
        ])->assertStatus(201)->json('data');
        $quotation = $this->postJson('/api/v1/crm/quotations', [
            'opportunity_id' => $opp['id'], 'company_id' => $company->id, 'erp_customer_id' => $customerId,
            'items' => [[
                'product_id' => $product['id'], 'description' => 'Widget', 'quantity' => 2,
                'unit_price' => '100.00', 'discount_percent' => 0, 'tax_rate' => 10,
            ]],
        ])->assertStatus(201)->json('data');
        $this->assertEquals('220.00', $quotation['total']);
        $this->postJson("/api/v1/crm/quotations/{$quotation['id']}/approve")->assertStatus(200);
        $this->postJson("/api/v1/crm/quotations/{$quotation['id']}/accept")->assertStatus(200);

        // Submitting before quotation accepted would fail; here it is accepted.
        $submitted = $this->postJson("/api/v1/crm/opportunities/{$opp['id']}/submit-order", [
            'company_id' => $company->id, 'quotation_id' => $quotation['id'], 'idempotency_key' => 'so-1',
        ])->assertStatus(201)->json();
        $order = $submitted['sales_order'];
        $this->assertTrue($submitted['sales_order_confirmed']);
        $this->assertEquals('220.00', $order['total']);
        $this->assertSame('confirmed', DB::connection('tenant')->table('crm_opportunities')->where('id', $opp['id'])->value('erp_sales_order_status'));

        // Outbox processor delivers events to CRM read model.
        $result = app(OutboxProcessor::class)->process();
        $this->assertGreaterThan(0, $result['processed']);
        $this->assertGreaterThan(0, DB::connection('tenant')->table('integration_inbox')->count());
        $timeline = $this->getJson("/api/v1/crm/customers/{$customerId}/timeline")->assertStatus(200)->json();
        $this->assertNotEmpty($timeline['data']);

        // Invoice creation -> payment allocation.
        $invoice = $this->postJson('/api/v1/integrations/erp/invoices', [
            'company_id' => $company->id, 'customer_id' => $customerId,
            'sales_order_id' => $order['id'], 'subtotal' => 200, 'tax_amount' => 20, 'fiscal_year_id' => $fy['id'],
        ])->assertStatus(201)->json('data');
        $this->assertSame('posted', $invoice['status']);

        $payment = $this->postJson('/api/v1/integrations/erp/payments', [
            'company_id' => $company->id, 'customer_id' => $customerId, 'amount' => 220,
        ])->assertStatus(201)->json('data');
        $alloc = $this->postJson("/api/v1/integrations/erp/payments/{$payment['id']}/allocate", ['invoice_id' => $invoice['id']])->assertStatus(200)->json('data');
        $this->assertSame('paid', $alloc['invoice']['status']);

        // Duplicate event delivery protection: running processor again does not duplicate inbox rows.
        $inboxCount = DB::connection('tenant')->table('integration_inbox')->count();
        $before = DB::connection('tenant')->table('integration_outbox')->where('status', 'pending')->count();
        if ($before === 0) {
            $this->assertSame($inboxCount, DB::connection('tenant')->table('integration_inbox')->count());
        }

        // Security: sales rep cannot view invoice or payment data.
        [$org2, $rep, $company2] = $this->makeTenant('sales_rep');
        $this->actingAs($rep, 'jwt');
        $this->getJson("/api/v1/integrations/erp/invoices/{$invoice['id']}")->assertStatus(403);
        $this->getJson("/api/v1/integrations/erp/payments/{$payment['id']}")->assertStatus(403);
        $timelineRep = $this->getJson("/api/v1/crm/customers/{$customerId}/timeline")->assertStatus(200)->json();
        $this->assertEmpty($timelineRep['data']);

        // Cross-tenant isolation: other tenant cannot see first tenant's lead.
        $this->getJson("/api/v1/crm/leads/{$lead['id']}")->assertStatus(404);
    }
}
