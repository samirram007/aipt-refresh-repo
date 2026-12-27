<?php

namespace App\Modules\TenantTransactional\v1\Integrations\Contracts;

interface PaymentIntegrationInterface
{
    public function find(string $tenantId, string $id): ?array;

    public function recentForCustomer(string $tenantId, string $customerId, int $limit = 10): array;
}
