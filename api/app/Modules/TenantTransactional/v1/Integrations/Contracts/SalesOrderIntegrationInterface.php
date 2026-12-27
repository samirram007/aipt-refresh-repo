<?php

namespace App\Modules\TenantTransactional\v1\Integrations\Contracts;

interface SalesOrderIntegrationInterface
{
    public function submit(string $tenantId, string $companyId, array $data, ?string $idempotencyKey = null, string $userId = '', ?string $correlationId = null): array;

    public function find(string $tenantId, string $id): ?array;
}
