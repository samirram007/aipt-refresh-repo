<?php

namespace App\Modules\CentralModule\v1\Platform\Contracts;

interface PlatformUserAuthServiceInterface
{
    public function login(array $credentials): array;

    public function register(array $data): array;
}
