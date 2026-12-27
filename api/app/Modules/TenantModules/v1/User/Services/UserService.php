<?php

namespace App\Modules\TenantModules\v1\User\Services;

use App\Modules\TenantModules\v1\User\Contracts\UserServiceInterface;
use App\Modules\TenantModules\v1\User\Models\UserAccount;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class UserService implements UserServiceInterface
{
    protected $resources = ['roles'];

    public function getAll(): Collection
    {
        // return UserAccount::all()->load($this->resources);
        return UserAccount::with($this->resources)->get();
    }

    public function getById(string $id): UserAccount
    {
        return UserAccount::findOrFail($id);
    }

    public function store(array $data): UserAccount
    {
        return UserAccount::create($data);
    }

    public function findOrCreateSocialUser($socialUser, string $provider): UserAccount
    {
        // 1. Try to find by provider + provider_id (most reliable)
        $user = UserAccount::where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if ($user) {
            // Update avatar/name in case they changed it
            $user->update([
                'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                'avatar' => $socialUser->getAvatar(),
                'email' => $socialUser->getEmail() ?? $user->email,
            ]);

            return $user;
        }

        // 2. If not found by provider_id, try by email (account linking)
        if ($email = $socialUser->getEmail()) {
            $user = UserAccount::where('email', $email)->first();
            if ($user) {
                // Link this social account to existing email/password user
                $user->update([
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                    'avatar' => $socialUser->getAvatar(),
                ]);

                return $user;
            }
        }

        // 3. Create brand new user
        return UserAccount::create([
            'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'User',
            'email' => $socialUser->getEmail(),
            'provider' => $provider,
            'provider_id' => $socialUser->getId(),
            'avatar' => $socialUser->getAvatar(),
            'password' => bcrypt(Str::random(32)),
            'email_verified_at' => $socialUser->getEmail() ? now() : null,
            'status' => 'active',
        ]);
    }

    public function syncAvatar(UserAccount $user, ?string $avatarUrl): void
    {
        if ($avatarUrl && $user->avatar !== $avatarUrl) {
            $user->update(['avatar' => $avatarUrl]);
        }
    }

    public function update(array $data, string $id): UserAccount
    {
        $record = UserAccount::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = UserAccount::findOrFail($id);

        return $record->delete();
    }
}
