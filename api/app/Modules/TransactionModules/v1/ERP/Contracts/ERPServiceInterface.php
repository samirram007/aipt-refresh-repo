<?php

namespace App\Modules\TransactionModules\v1\ERP\Contracts;

interface ERPServiceInterface
{
    public function create(string $tenantId, string $companyId, array $data): object;

    public function list(string $tenantId, ?string $companyId = null): array;

    public function find(string $tenantId, string $companyId, string $id): ?object;

    public function listPriceLists(string $tenantId, ?string $companyId = null): array;
}
