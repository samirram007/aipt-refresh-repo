<?php

namespace App\Modules\TenantTransactional\v1\Integrations\Controllers\Api;

use App\Modules\CentralModule\v1\Platform\Services\CompanyService;
use App\Modules\TenantTransactional\v1\ERP\Services\CustomerService;
use App\Modules\TenantTransactional\v1\ERP\Services\DeliveryService;
use App\Modules\TenantTransactional\v1\ERP\Services\FiscalYearService;
use App\Modules\TenantTransactional\v1\ERP\Services\InventoryService;
use App\Modules\TenantTransactional\v1\ERP\Services\PaymentService;
use App\Modules\TenantTransactional\v1\ERP\Services\ProductService;
use App\Modules\TenantTransactional\v1\ERP\Services\SalesOrderService;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\InventoryIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\InvoiceIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\PaymentIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\SalesOrderIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Events\OutboxRecorder;
use App\Support\Money;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IntegrationController extends Controller
{
    public function __construct(
        private CustomerService $customers,
        private ProductService $products,
        private SalesOrderService $salesOrders,
        private SalesOrderIntegrationInterface $orderIntegration,
        private PaymentService $payments,
        private DeliveryService $deliveries,
        private InventoryIntegrationInterface $inventory,
        private InvoiceIntegrationInterface $invoices,
        private PaymentIntegrationInterface $paymentIntegration,
        private CompanyService $companies,
    ) {}

    public function customers(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => $this->customers->list($ctx->tenantId, $request->only(['company_id', 'search']))]);
    }

    public function storeCustomer(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'company_id' => 'required|uuid',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'tax_number' => 'nullable|string|max:100',
            'credit_limit' => 'nullable|numeric|min:0',
            'crm_contact_id' => 'nullable|uuid',
        ]);

        $customer = $this->customers->createOrIdentify($ctx->tenantId, $data['company_id'], $data, $request->header('Idempotency-Key'));

        return response()->json(['data' => (array) $customer], 201);
    }

    public function products(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => $this->products->list($ctx->tenantId, $request->query('company_id'))]);
    }

    public function storeProduct(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'company_id' => 'required|uuid',
            'sku' => 'required|string|max:100',
            'name' => 'required|string|max:255',
            'unit_price' => 'nullable|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0',
            'is_service' => 'nullable|boolean',
        ]);

        return response()->json(['data' => $this->products->create($ctx->tenantId, $data['company_id'], $data)], 201);
    }

    public function priceLists(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => $this->products->listPriceLists($ctx->tenantId, $request->query('company_id'))]);
    }

    public function availability(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $companyId = $request->query('company_id') ?: $ctx->companyId;
        if (! $companyId) {
            abort(422, 'company_id is required.');
        }
        $this->companies->assertAccessible($ctx->tenantId, $companyId);

        return response()->json(['data' => $this->inventory->availability($ctx->tenantId, $companyId, $request->query('product_id'))]);
    }

    public function storeSalesOrder(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'company_id' => 'required|uuid',
            'customer_id' => 'required|uuid',
            'fiscal_year_id' => 'nullable|uuid',
            'order_number' => 'nullable|string|max:100',
            'currency' => 'nullable|string|size:3',
            'notes' => 'nullable|string',
            'crm_opportunity_id' => 'nullable|uuid',
            'crm_quotation_id' => 'nullable|uuid',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|uuid',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.unit_price' => 'nullable|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'items.*.tax_rate' => 'nullable|numeric|min:0',
            'items.*.description' => 'nullable|string',
        ]);

        $order = $this->orderIntegration->submit(
            $ctx->tenantId,
            $data['company_id'],
            $data,
            $request->header('Idempotency-Key'),
            $ctx->userId,
            $request->header('X-Correlation-Id'),
        );

        return response()->json(['data' => $order], 201);
    }

    public function showSalesOrder(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $order = $this->orderIntegration->find($ctx->tenantId, $id);
        if (! $order) {
            abort(404, 'Sales order not found.');
        }

        return response()->json(['data' => $order]);
    }

    public function showInvoice(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $invoice = $this->invoices->find($ctx->tenantId, $id);
        if (! $invoice) {
            abort(404, 'Invoice not found.');
        }

        return response()->json(['data' => $invoice]);
    }

    public function showPayment(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $payment = $this->paymentIntegration->find($ctx->tenantId, $id);
        if (! $payment) {
            abort(404, 'Payment not found.');
        }

        return response()->json(['data' => $payment]);
    }

    public function storeInvoice(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'company_id' => 'required|uuid',
            'customer_id' => 'required|uuid',
            'sales_order_id' => 'nullable|uuid',
            'invoice_number' => 'nullable|string|max:100',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'issue_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'fiscal_year_id' => 'nullable|uuid',
        ]);
        $this->companies->assertAccessible($ctx->tenantId, $data['company_id']);

        $id = (string) Str::uuid7();
        $record = [
            'id' => $id,
            'tenant_id' => $ctx->tenantId,
            'company_id' => $data['company_id'],
            'customer_id' => $data['customer_id'],
            'sales_order_id' => $data['sales_order_id'] ?? null,
            'invoice_number' => $data['invoice_number'] ?? 'INV-'.strtoupper(substr($id, 0, 8)),
            'status' => 'posted',
            'subtotal' => Money::normalize($data['subtotal']),
            'tax_amount' => Money::normalize($data['tax_amount'] ?? 0),
            'total' => Money::sum([$data['subtotal'], $data['tax_amount'] ?? 0]),
            'amount_paid' => '0.00',
            'issue_date' => $data['issue_date'] ?? now()->toDateString(),
            'due_date' => $data['due_date'] ?? null,
            'fiscal_year_id' => $data['fiscal_year_id'] ?? $ctx->fiscalYearId,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        DB::connection('tenant')->table('invoices')->insert($record);

        return response()->json(['data' => $record], 201);
    }

    public function storePayment(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'company_id' => 'required|uuid',
            'customer_id' => 'required|uuid',
            'amount' => 'required|numeric|min:0.01',
            'method' => 'nullable|string|max:50',
            'reference' => 'nullable|string|max:100',
        ]);
        $this->companies->assertAccessible($ctx->tenantId, $data['company_id']);

        return response()->json(['data' => $this->payments->receive($ctx->tenantId, $data['company_id'], $data)], 201);
    }

    public function allocatePayment(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate(['invoice_id' => 'required|uuid']);

        return response()->json(['data' => $this->payments->allocate($ctx->tenantId, $id, $data['invoice_id'])]);
    }

    public function reversePayment(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);

        return response()->json(['data' => $this->payments->reverse($ctx->tenantId, $id)]);
    }

    public function storeDelivery(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'sales_order_id' => 'required|uuid',
            'delivery_number' => 'nullable|string|max:100',
            'tracking_number' => 'nullable|string|max:100',
        ]);

        return response()->json(['data' => $this->deliveries->create($ctx->tenantId, $data['sales_order_id'], $data)], 201);
    }

    public function updateDelivery(Request $request, string $id)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'status' => 'required|string|in:dispatched,delivered,failed',
            'reason' => 'nullable|string',
        ]);

        return response()->json(['data' => $this->deliveries->updateStatus($ctx->tenantId, $id, $data['status'], $data['reason'] ?? null)]);
    }

    public function storeFiscalYear(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'company_id' => 'required|uuid',
            'name' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'nullable|string|in:open,closed',
        ]);
        $this->companies->assertAccessible($ctx->tenantId, $data['company_id']);

        return response()->json(['data' => app(FiscalYearService::class)->create($ctx->tenantId, $data['company_id'], $data)], 201);
    }

    public function setInventory(Request $request)
    {
        $ctx = TenantContext::fromRequest($request);
        $data = $request->validate([
            'company_id' => 'required|uuid',
            'warehouse_id' => 'required|uuid',
            'product_id' => 'required|uuid',
            'quantity_on_hand' => 'required|numeric|min:0',
        ]);
        $this->companies->assertAccessible($ctx->tenantId, $data['company_id']);

        return response()->json(['data' => app(InventoryService::class)->setStock($ctx->tenantId, $data['company_id'], $data['warehouse_id'], $data['product_id'], (float) $data['quantity_on_hand'])], 201);
    }

    public function webhook(Request $request)
    {
        $secret = config('crm_erp.webhooks.secret');
        $signature = (string) $request->header('X-Signature', '');
        $expected = hash_hmac('sha256', $request->getContent(), (string) $secret);

        if (! hash_equals($expected, $signature)) {
            abort(401, 'Invalid webhook signature.');
        }

        $data = $request->validate([
            'event_type' => 'required|string',
            'tenant_id' => 'required|uuid',
            'aggregate_type' => 'required|string',
            'aggregate_id' => 'required|string',
            'payload' => 'required|array',
        ]);

        app(OutboxRecorder::class)->recordRaw(array_merge($data, [
            'event_id' => $request->input('event_id', (string) Str::uuid7()),
            'company_id' => $request->input('company_id'),
            'occurred_at' => $request->input('occurred_at', now()->toIso8601String()),
        ]));

        return response()->json(['status' => 'accepted'], 202);
    }
}
