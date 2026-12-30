<?php

namespace App\Modules\BaseModules\v1\Auth\Services;

use App\Modules\BaseModules\v1\Auth\Contracts\AuthInterface;
use App\Modules\BaseModules\v1\Auth\Repositories\AuthRepository;

class AuthService implements AuthInterface
{
    

    public function __construct(protected AuthRepository $repository)    {    }

    public function login(array $data): array
    {
        return $this->repository->login($data);
    }

    public function register(array $data): array
    {
        return $this->repository->register($data);
    }

    public function logout(): bool
    {
        return $this->repository->logout();
    }

    public function refreshToken(): string
    {
        return $this->repository->refreshToken();
    }

    public function me(): array
    {
        return $this->repository->me();
    }

    public function changePassword(string $currentPassword, string $newPassword): array
    {
        return $this->repository->changePassword($currentPassword, $newPassword);
    }

    public function resetPassword(string $email): bool
    {
        return $this->repository->resetPassword($email);
    }

    public function updatePassword(string $token, string $password): bool
    {
        return $this->repository->updatePassword($token, $password);
    }
}
