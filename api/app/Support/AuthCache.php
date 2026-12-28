<?php

namespace App\Support;

use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Platform\Models\TenantUser;
use Illuminate\Support\Facades\Cache;

/**
 * Caches JWT-authenticated users, their tenant tenant and tenant users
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

    public function getTenant(string $tenantId): ?Company
    {
        if ($tenantId === '') {
            return null;
        }

        $key = "auth:tenant:{$tenantId}";

        if (Cache::has($key)) {
            $id = Cache::get($key);
            if ($id === false || $id === null) {
                return null;
            }

            return Company::find($id);
        }

        $tenant = Company::find($tenantId);
        if ($tenant) {
            Cache::put($key, $tenant->getKey(), $this->ttl());
        }

        return $tenant;
    }

    /**
     * Cache tenant-user membership resolution by tenant and user id.
     */
    public function getTenantUser(string $tenantId, string $userId): ?TenantUser
    {
        $key = "auth:tenant_user:{$tenantId}:{$userId}";

        if (Cache::has($key)) {
            $id = Cache::get($key);
            if ($id === false || $id === null) {
                return null;
            }

            return TenantUser::where('tenant_id', $tenantId)->find($id);
        }

        $tenantUser = TenantUser::where('tenant_id', $tenantId)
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
            "auth:tenant_user:{$tenantUser->tenant_id}:{$tenantUser->getKey()}",
            $tenantUser->getKey(),
            $this->ttl()
        );
    }

    public function forgetUser(string $userId, ?string $tenantId = null): void
    {
        Cache::forget("auth:user:{$userId}");
        if ($tenantId) {
            Cache::forget("auth:tenant:{$tenantId}");
        }
    }

    public function forgetTenant(string $tenantId): void
    {
        Cache::forget("auth:tenant:{$tenantId}");
    }

    private function tokenKey(string $token): string
    {
        return 'auth:jwt:'.hash('sha256', $token);
    }
}
