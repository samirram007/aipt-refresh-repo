<?php

namespace App\Modules\CentralModule\v1\Tenant\Services;

use App\Modules\BaseModules\v1\Auth\Contracts\AuthInterface;
use App\Modules\CentralModule\v1\Tenant\Contracts\TenantAuthServiceInterface;

class TenantAuthService implements TenantAuthServiceInterface
{
    public function __construct(private AuthInterface $auth) {}

    public function login(array $data): array
    {
        return $this->auth->login($data);
    }

    public function register(array $data): array
    {
        return $this->auth->register($data);
    }

    public function logout(): bool
    {
        return $this->auth->logout();
    }
}
