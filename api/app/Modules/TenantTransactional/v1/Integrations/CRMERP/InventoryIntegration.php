<?php

namespace App\Modules\TenantTransactional\v1\Integrations\CRMERP;

use App\Modules\TenantTransactional\v1\ERP\Services\InventoryService;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\InventoryIntegrationInterface;

class InventoryIntegration implements InventoryIntegrationInterface
{
    public function __construct(private InventoryService $inventory) {}

    public function availability(string $tenantId, string $companyId, ?string $productId = null): array
    {
        return $this->inventory->availability($tenantId, $companyId, $productId);
    }
}
