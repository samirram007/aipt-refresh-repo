<?php

namespace App\Modules\TransactionModules\v1\Integrations\External;

use App\Modules\TransactionModules\v1\ERP\Services\InventoryService;
use App\Modules\TransactionModules\v1\Integrations\Contracts\InventoryIntegrationInterface;

class InventoryIntegration implements InventoryIntegrationInterface
{
    public function __construct(private InventoryService $inventory) {}

    public function availability(string $tenantId, string $companyId, ?string $productId = null): array
    {
        return $this->inventory->availability($tenantId, $companyId, $productId);
    }
}
