<?php

namespace App\Modules\BaseModules\v1\Auth\Services;

use App\Modules\BaseModules\v1\Auth\Contracts\AuthInterface;
use App\Modules\BaseModules\v1\Auth\DTOs\LoginDTO;
use App\Modules\BaseModules\v1\Auth\DTOs\RegisterDTO;
use App\Modules\BaseModules\v1\Auth\Repositories\AuthRepository;

class AuthService implements AuthInterface
{
    protected $repository;

    public function __construct(AuthRepository $repository)
    {
        $this->repository = $repository;
    }

    public function login(LoginDTO $loginDTO): array
    {
        return $this->repository->login($loginDTO);
    }

    public function register(RegisterDTO $registerDTO): array
    {
        return $this->repository->register($registerDTO);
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
