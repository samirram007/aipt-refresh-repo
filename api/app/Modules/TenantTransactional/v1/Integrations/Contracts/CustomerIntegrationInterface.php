<?php

namespace App\Modules\TenantTransactional\v1\Integrations\Contracts;

interface CustomerIntegrationInterface
{
    public function ensureCustomer(string $tenantId, string $companyId, array $data, ?string $idempotencyKey = null, ?string $correlationId = null): array;
}
