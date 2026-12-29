<?php

namespace App\Modules\CentralModule\v1\Tenant\Contracts;

interface TenantAuthServiceInterface
{
    public function login(array $data): array;

    public function register(array $data): array;

    public function logout(): bool;
}
