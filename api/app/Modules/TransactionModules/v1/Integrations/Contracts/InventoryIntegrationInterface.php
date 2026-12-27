<?php

namespace App\Modules\TransactionModules\v1\Integrations\Contracts;

interface InventoryIntegrationInterface
{
    public function availability(string $tenantId, string $companyId, ?string $productId = null): array;
}
