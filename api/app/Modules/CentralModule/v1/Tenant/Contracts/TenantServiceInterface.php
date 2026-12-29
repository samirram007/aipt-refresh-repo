<?php

namespace App\Modules\CentralModule\v1\Tenant\Contracts;

interface TenantServiceInterface
{
    public function getTenantById(string $tenantId): ?\App\Modules\CentralModule\v1\Platform\Models\Tenant;

    public function getTenantByDomain(string $domain): ?\App\Modules\CentralModule\v1\Platform\Models\Tenant;

    public function createTenant(array $data): \App\Modules\CentralModule\v1\Platform\Models\Tenant;

    public function updateTenant(string $tenantId, array $data): ?\App\Modules\CentralModule\v1\Platform\Models\Tenant;

    public function deleteTenant(string $tenantId): bool;
}