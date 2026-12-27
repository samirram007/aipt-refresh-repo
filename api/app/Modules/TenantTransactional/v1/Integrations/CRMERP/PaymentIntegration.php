<?php

namespace App\Modules\TenantTransactional\v1\Integrations\CRMERP;

use App\Modules\TenantTransactional\v1\Integrations\Contracts\PaymentIntegrationInterface;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

class PaymentIntegration implements PaymentIntegrationInterface
{
    public function find(string $tenantId, string $id): ?array
    {
        $payment = DB::connection('tenant')->table('erp_payments')
            ->where('tenant_id', $tenantId)->where('id', $id)->first();

        if (! $payment) {
            return null;
        }

        $data = (array) $payment;
        $data['amount'] = Money::normalize($data['amount'] ?? 0);

        return $data;
    }

    public function recentForCustomer(string $tenantId, string $customerId, int $limit = 10): array
    {
        return DB::connection('tenant')->table('erp_payments')
            ->where('tenant_id', $tenantId)
            ->where('customer_id', $customerId)
            ->orderByDesc('received_at')
            ->limit($limit)
            ->get()
            ->map(function ($row) {
                $data = (array) $row;
                $data['amount'] = Money::normalize($data['amount'] ?? 0);

                return $data;
            })->all();
    }
}
