<?php

namespace App\Modules\CentralModule\v1\Tenant\Repositories;

use App\Modules\BaseModules\v1\Auth\Contracts\AuthInterface;
 
use App\Modules\BaseModules\v1\UserFiscalYear\Models\UserFiscalYear;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Currency\Models\Currency;
use App\Modules\CentralModule\v1\Tenant\Contracts\TenantAuthServiceInterface;
use App\Modules\CentralModule\v1\Tenant\Models\Tenant;
use App\Services\TenantDatabaseManager;
use App\Services\TenantProvisioner;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class TenantAuthRepository implements TenantAuthServiceInterface
{
    public function __construct(
       
    ) {
        
    }

    public function login(array $data): string|array
    {
        $email = (string) ($data['email'] ?? '');
        $password = (string) ($data['password'] ?? '');

        try {
            if (! $token = JWTAuth::attempt([
                'email' => $email,
                'password' => $password,
            ])) {
                return ['error' => ['message' => 'Invalid credentials'], 'status' => 401];
            }
        } catch (JWTException) {
            //     throw ValidationException::withMessages([
            //     'email' => ['The provided credentials are incorrect.'],
            // ]);
            return ['error' => ['message' => 'Could not create token'], 'status' => 500];
        }

        // $tenant = Tenant::query()
        //     ->with('companies')
        //     ->find(JWTAuth::user()->getKey());
  return $token;
        // return [ 
        //     'tenant' => $this->tenantPayload($tenant),
        //     'token' => $token, 
        //     'status' => 200,
        // ];
    }

    public function register(array $data): array
    {
        $name = (string) ($data['name'] ?? '');
        $email = (string) ($data['email'] ?? '');
        $password = (string) ($data['password'] ?? '');

        $slug = $this->uniqueTenantSlug($name);

        $tenant = Tenant::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'domain' => null,
            'role' => 'admin',
        ]);

      
        $tenant->save();

        $token = JWTAuth::fromUser($tenant);
return $token;
        // return [ 
        //     'tenant' => $tenant->only(['id', 'name', 'email', 'slug', 'domain', 'role']),
        //     'token' => $token,
            
        //     ...$this->authContextPayload($tenant),
        //     'status' => 201,
        // ];
    }

    private function uniqueTenantSlug(string $base): string
    {
        $base = trim(strtolower($base), '-') ?: 'workspace';
        $base = substr($base, 0, 55);
        $reserved = array_map('strtolower', (array) config('platform.reserved_subdomains', []));
        $slug = $base;
        $suffix = 2;

        while (Company::query()->where('slug', $slug)->orWhere('subdomain', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    public function logout(): bool
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());

            return true;
        } catch (JWTException) {
            return false;
        }
    }

    public function refreshToken(): string
    {
        try {
            return JWTAuth::refresh();
        } catch (JWTException) {
            return '';
        }
    }

    public function me(): Tenant|array
    {
        $authTenant = auth('tenant')->user();

        if (! $authTenant) {
            return ['error' => ['message' => 'Unauthenticated.'], 'status' => 401];
        }

        $tenant = Tenant::query()
            ->with(['companies','tenantModules'])
            ->find($authTenant->getAuthIdentifier());

        if (! $tenant) {
            return ['error' => ['message' => 'Unauthenticated.'], 'status' => 401];
        }

        return  $tenant ;
    }

    public function resetPassword(string $email): bool
    {
        return true;
    }

    public function updatePassword(string $token, string $password): bool
    {
        return true;
    }

    public function changePassword(string $currentPassword, string $newPassword): array
    {
        $tenant = JWTAuth::user();

        if (! $tenant) {
            return ['error' => ['message' => 'Unauthenticated.'], 'status' => 401];
        }

        if (! Hash::check($currentPassword, $tenant->password)) {
            return ['error' => ['message' => 'The current password is incorrect.'], 'status' => 422];
        }

        $tenant->password = $newPassword;
        $tenant->save();

        return ['message' => 'Password changed successfully.', 'status' => 200];
    }

    /**
     * Resolve the company fixed by the active subdomain and the user's saved
     * fiscal-year selection. The frontend uses this to block the app until a
     * fiscal year is chosen.
     *
     * @return array{company: array<string, mixed>|null, userFiscalYear: array<string, mixed>|null}
     */
   

     

   
}
