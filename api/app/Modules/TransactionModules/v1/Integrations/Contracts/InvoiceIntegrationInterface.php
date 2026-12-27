<?php

namespace App\Modules\TransactionModules\v1\Integrations\Contracts;

interface InvoiceIntegrationInterface
{
    public function find(string $tenantId, string $id): ?array;

    public function outstandingForCustomer(string $tenantId, string $customerId): array;
}
