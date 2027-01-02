<?php

namespace App\Modules\BaseModules\v1\Auth\Services;

use App\Modules\BaseModules\v1\Auth\Contracts\AuthServiceInterface;
use App\Modules\BaseModules\v1\Auth\Repositories\AuthRepository;
use App\Modules\BaseModules\v1\User\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AuthService implements AuthServiceInterface
{
    public function __construct(protected AuthRepository $repository) {}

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

    public function updateProfile(array $data): array
    {
        return $this->repository->updateProfile($data);
    }

    public function updateAvatar(UploadedFile $file): array
    {
        return $this->repository->updateAvatar($file);
    }

    public function removeAvatar(): array
    {
        return $this->repository->removeAvatar();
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

    public function avatarFile(string $userId): array
    {
        $user = User::query()->find($userId);

        if (! $user || ! $user->avatar) {
            abort(404, 'Profile image not found.');
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($user->avatar)) {
            abort(404, 'Profile image not found.');
        }

        $contents = $disk->get($user->avatar);
        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->buffer($contents);

        return ['contents' => $contents, 'mimeType' => $mimeType];
    }

    public function domainExists(string $domain, string $exceptUserId): bool
    {
        return User::query()
            ->where('domain', $domain)
            ->where('id', '!=', $exceptUserId)
            ->exists();
    }

    public function emailTaken(string $email, string $exceptUserId): bool
    {
        return User::query()
            ->where('email', $email)
            ->where('id', '!=', $exceptUserId)
            ->exists();
    }

    public function updateDomain(string $userId, string $domain): void
    {
        User::query()->where('id', $userId)->update(['domain' => $domain]);
    }
}
