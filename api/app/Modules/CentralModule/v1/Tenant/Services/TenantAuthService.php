<?php

namespace App\Modules\CentralModule\v1\Tenant\Services;

use App\Modules\BaseModules\v1\Auth\Contracts\AuthInterface;
use App\Modules\CentralModule\v1\Tenant\Contracts\TenantAuthServiceInterface;
use App\Modules\CentralModule\v1\Tenant\Repositories\TenantAuthRepository;

class TenantAuthService implements TenantAuthServiceInterface
{
    public function __construct(private TenantAuthRepository $auth) {}

    public function login(array $data): string|array
    {
        // dd('TenantAuthService login called with data:', $this->auth->login($data));
        return $this->auth->login($data);
    }

    public function register(array $data): string|array
    {
        return $this->auth->register($data);
    }

    public function me(): \App\Modules\CentralModule\v1\Tenant\Models\Tenant|array
    {
        return $this->auth->me();
    }

    public function logout(): bool
    {
        return $this->auth->logout();
    }
}
