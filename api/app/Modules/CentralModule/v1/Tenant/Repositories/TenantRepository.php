<?php

namespace App\Modules\CentralModule\v1\Tenant\Repositories;

use App\Modules\CentralModule\v1\Tenant\Contracts\TenantServiceInterface;
use App\Modules\CentralModule\v1\Tenant\Models\Tenant;
use Illuminate\Database\Eloquent\Collection;

interface TenantRepositoryInterface extends TenantServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $tenantId): ?Tenant;

    public function getByDomain(string $domain): ?Tenant;

    public function create(array $data): Tenant;

    public function update(string $tenantId, array $data): ?Tenant;

    public function delete(string $tenantId): bool;
}
