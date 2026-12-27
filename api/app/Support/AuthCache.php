<?php

namespace App\Support;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Platform\Models\TenantUser;
use App\Modules\TenantModules\v1\User\Models\User;
use Illuminate\Support\Facades\Cache;

/**
 * Caches JWT-authenticated users, their tenant organization and tenant users
 * so repeated API requests do not hit the central database for every call.
 */
class AuthCache
{
    public function ttl(): int
    {
        return (int) config('jwt.cache_ttl', 300);
    }

    public function getTokenUser(string $token): ?array
    {
        $entry = Cache::get($this->tokenKey($token));

        if (! is_array($entry) || ($entry['expires_at'] ?? 0) <= time()) {
            return null;
        }

        $user = $this->getUser($entry['user_id'] ?? '');
        if (! $user) {
            return null;
        }

        return ['user' => $user, 'expires_at' => $entry['expires_at']];
    }

    public function putTokenUser(string $token, string $userId, int $expiresAt): void
    {
        $ttl = max(1, min($this->ttl(), $expiresAt - time()));
        Cache::put($this->tokenKey($token), [
            'user_id' => $userId,
            'expires_at' => $expiresAt,
        ], $ttl);
    }

    public function forgetToken(string $token): void
    {
        Cache::forget($this->tokenKey($token));
    }

    public function getUser(string $userId): ?User
    {
        if ($userId === '') {
            return null;
        }

        $key = "auth:user:{$userId}";

        if (Cache::has($key)) {
            $id = Cache::get($key);
            if ($id === false || $id === null) {
                return null;
            }

            return User::find($id);
        }

        $user = User::find($userId);
        if ($user) {
            Cache::put($key, $user->getKey(), $this->ttl());
        }

        return $user;
    }

    public function getOrganization(string $organizationId): ?Company
    {
        if ($organizationId === '') {
            return null;
        }

        $key = "auth:tenant:{$organizationId}";

        if (Cache::has($key)) {
            $id = Cache::get($key);
            if ($id === false || $id === null) {
                return null;
            }

            return Company::find($id);
        }

        $organization = Company::find($organizationId);
        if ($organization) {
            Cache::put($key, $organization->getKey(), $this->ttl());
        }

        return $organization;
    }

    /**
     * Cache tenant-user membership resolution by tenant and user id.
     */
    public function getTenantUser(string $organizationId, string $userId): ?TenantUser
    {
        $key = "auth:tenant_user:{$organizationId}:{$userId}";

        if (Cache::has($key)) {
            $id = Cache::get($key);
            if ($id === false || $id === null) {
                return null;
            }

            return TenantUser::where('tenant_id', $organizationId)->find($id);
        }

        $tenantUser = TenantUser::where('tenant_id', $organizationId)
            ->where(function ($q) use ($userId) {
                $q->where('id', $userId)->orWhere('email', $userId);
            })
            ->first();

        Cache::put($key, $tenantUser?->getKey() ?? false, $this->ttl());

        return $tenantUser;
    }

    public function putTenantUser(TenantUser $tenantUser): void
    {
        Cache::put(
            "auth:tenant_user:{$tenantUser->company_id}:{$tenantUser->getKey()}",
            $tenantUser->getKey(),
            $this->ttl()
        );
    }

    public function forgetUser(string $userId, ?string $organizationId = null): void
    {
        Cache::forget("auth:user:{$userId}");
        if ($organizationId) {
            Cache::forget("auth:tenant:{$organizationId}");
        }
    }

    public function forgetOrganization(string $organizationId): void
    {
        Cache::forget("auth:tenant:{$organizationId}");
    }

    private function tokenKey(string $token): string
    {
        return 'auth:jwt:'.hash('sha256', $token);
    }
}
