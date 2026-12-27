<?php

namespace App\Modules\TenantTransactional\v1\Integrations\Contracts;

interface DeliveryIntegrationInterface
{
    public function forCustomer(string $tenantId, string $customerId): array;
}
