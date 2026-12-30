<?php

namespace App\Modules\CentralModule\v1\Tenant\Contracts;

interface TenantAuthServiceInterface
{
    public function login(array $data): string|array;

    public function register(array $data): string|array;

    public function me(): \App\Modules\CentralModule\v1\Tenant\Models\Tenant|array;

    public function logout(): bool;
}
