<?php

namespace App\Modules\BaseModules\v1\Auth\Contracts;

use App\Modules\BaseModules\v1\Auth\DTOs\LoginDTO;
use App\Modules\BaseModules\v1\Auth\DTOs\RegisterDTO;

interface AuthInterface
{
    public function login(LoginDTO $loginDTO): array;

    public function register(RegisterDTO $registerDTO): array;

    public function logout(): bool;

    public function refreshToken(): string;

    public function me(): array;

    public function changePassword(string $currentPassword, string $newPassword): array;

    public function resetPassword(string $email): bool;

    public function updatePassword(string $token, string $password): bool;
}
