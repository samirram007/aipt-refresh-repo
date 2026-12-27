<?php

namespace App\Modules\TenantTransactional\v1\Integrations\Contracts;

interface InventoryIntegrationInterface
{
    public function availability(string $tenantId, string $companyId, ?string $productId = null): array;
}
