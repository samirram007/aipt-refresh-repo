<?php

namespace App\Modules\BaseModules\v1\Auth\Contracts;

interface AuthInterface
{
    public function login(array $data): array;

    public function register(array $data): array;

    public function logout(): bool;

    public function refreshToken(): string;

    public function me(): array;

    public function changePassword(string $currentPassword, string $newPassword): array;

    public function resetPassword(string $email): bool;

    public function updatePassword(string $token, string $password): bool;
}
