<?php

namespace App\Modules\CRMModule\v1\CRM\Controllers\Api;

use App\Modules\CRMModule\v1\CRM\Services\CRMService;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\DeliveryIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\InvoiceIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\PaymentIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\SalesOrderIntegrationInterface;
use App\Support\PermissionRegistry;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class TimelineController extends Controller
{
    public function __construct(
        private CRMService $service,
        private InvoiceIntegrationInterface $invoices,
        private PaymentIntegrationInterface $payments,
        private DeliveryIntegrationInterface $deliveries,
        private SalesOrderIntegrationInterface $salesOrders,
    ) {}

    public function show(Request $request, string $customerId)
    {
        $ctx = TenantContext::fromRequest($request);
        $entries = $this->service->timelineForCustomer($ctx, $customerId);

        $financial = [];
        if (PermissionRegistry::allows($ctx->role, 'erp.invoices.view')) {
            $financial = $this->invoices->outstandingForCustomer($ctx->tenantId, $customerId);
        }

        $payments = [];
        if (PermissionRegistry::allows($ctx->role, 'erp.payments.view')) {
            $payments = $this->payments->recentForCustomer($ctx->tenantId, $customerId);
        }

        $orders = DB::connection('tenant')->table('erp_sales_orders')
            ->where('tenant_id', $ctx->tenantId)->where('customer_id', $customerId)
            ->orderByDesc('created_at')->get()->map(fn ($r) => (array) $r)->all();

        return response()->json([
            'data' => $entries,
            'erp' => [
                'financial' => $financial,
                'recent_payments' => $payments,
                'open_sales_orders' => array_values(array_filter($orders, fn ($o) => ! in_array($o['status'], ['cancelled', 'fulfilled'], true))),
                'deliveries' => $this->deliveries->forCustomer($ctx->tenantId, $customerId),
            ],
        ]);
    }
}
