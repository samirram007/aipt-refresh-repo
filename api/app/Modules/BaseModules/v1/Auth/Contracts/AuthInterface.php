<?php

namespace App\Modules\BaseModules\v1\Auth\Contracts;

use Illuminate\Http\UploadedFile;

interface AuthInterface
{
    public function login(array $data): array;

    public function register(array $data): array;

    public function logout(): bool;

    public function refreshToken(): string;

    public function me(): array;

    public function updateProfile(array $data): array;

    public function updateAvatar(UploadedFile $file): array;

    public function removeAvatar(): array;

    public function changePassword(string $currentPassword, string $newPassword): array;

    public function resetPassword(string $email): bool;

    public function updatePassword(string $token, string $password): bool;
}
