<?php

namespace App\Support;

use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Platform\Models\Tenant;
use Illuminate\Support\Facades\Cache;

/**
 * Caches JWT-authenticated users, their tenant company and tenant users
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

    public function getCompany(string $companyId): ?Company
    {
        if ($companyId === '') {
            return null;
        }

        $key = "auth:company:{$companyId}";

        if (Cache::has($key)) {
            $id = Cache::get($key);
            if ($id === false || $id === null) {
                return null;
            }

            return Company::find($id);
        }

        $company = Company::find($companyId);
        if ($company) {
            Cache::put($key, $company->getKey(), $this->ttl());
        }

        return $company;
    }

    /**
     * Cache tenant-user membership resolution by tenant and user id.
     */
    public function getTenant(string $userId): ?Tenant
    {
        $key = "auth:tenant:{$userId}";

        if (Cache::has($key)) {
            $id = Cache::get($key);
            if ($id === false || $id === null) {
                return null;
            }

            return Tenant::find($id);
        }

        $tenant = Tenant::where(function ($q) use ($userId) {
            $q->where('id', $userId)->orWhere('email', $userId);
        })
            ->first();

        Cache::put($key, $tenant?->getKey() ?? false, $this->ttl());

        return $tenant;
    }

    public function putTenant(Tenant $tenant): void
    {
        Cache::put(
            "auth:tenant:{$tenant->getKey()}",
            $tenant->getKey(),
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
