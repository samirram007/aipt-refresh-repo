<?php

namespace App\Modules\CentralModule\v1\Tenant\Contracts;

use App\Modules\CentralModule\v1\Tenant\Models\Tenant;

interface TenantAuthServiceInterface
{
    public function login(array $data): string|array;

    public function register(array $data): string|array;

    public function me(): Tenant|array;

    public function logout(): bool;
}
