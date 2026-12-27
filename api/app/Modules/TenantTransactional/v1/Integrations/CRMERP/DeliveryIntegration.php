<?php

namespace App\Modules\TenantTransactional\v1\Integrations\CRMERP;

use App\Modules\TenantTransactional\v1\Integrations\Contracts\DeliveryIntegrationInterface;
use Illuminate\Support\Facades\DB;

class DeliveryIntegration implements DeliveryIntegrationInterface
{
    public function forCustomer(string $tenantId, string $customerId): array
    {
        return DB::connection('tenant')->table('erp_deliveries')
            ->join('erp_sales_orders', 'erp_sales_orders.id', '=', 'erp_deliveries.sales_order_id')
            ->where('erp_deliveries.company_id', $tenantId)
            ->where('erp_sales_orders.customer_id', $customerId)
            ->select('erp_deliveries.*')
            ->orderByDesc('erp_deliveries.created_at')
            ->get()
            ->map(fn ($r) => (array) $r)
            ->all();
    }
}
