<?php

namespace App\Modules\TenantTransactional\v1\Integrations\CRMERP;

use App\Modules\TenantTransactional\v1\ERP\Services\CustomerService;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\CustomerIntegrationInterface;
use App\Support\Money;

class CustomerIntegration implements CustomerIntegrationInterface
{
    public function __construct(private CustomerService $customers) {}

    public function ensureCustomer(string $tenantId, string $companyId, array $data, ?string $idempotencyKey = null, ?string $correlationId = null): array
    {
        $customer = $this->customers->createOrIdentify($tenantId, $companyId, $data, $correlationId);

        return [
            'id' => $customer->id,
            'code' => $customer->code,
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'status' => $customer->status,
            'company_id' => $customer->company_id,
            'credit_limit' => Money::normalize($customer->credit_limit),
            'outstanding_balance' => Money::normalize($customer->outstanding_balance),
        ];
    }
}
