<?php

namespace App\Modules\TenantTransactional\v1\Integrations\CRMERP;

use App\Modules\TenantTransactional\v1\ERP\Services\SalesOrderService;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\SalesOrderIntegrationInterface;

class SalesOrderIntegration implements SalesOrderIntegrationInterface
{
    public function __construct(private SalesOrderService $salesOrders) {}

    public function submit(string $tenantId, string $companyId, array $data, ?string $idempotencyKey = null, string $userId = '', ?string $correlationId = null): array
    {
        return $this->salesOrders->createFromRequest($tenantId, $companyId, $data, $idempotencyKey, $userId, $correlationId);
    }

    public function find(string $tenantId, string $id): ?array
    {
        return $this->salesOrders->find($tenantId, $id);
    }
}
