<?php

namespace App\Modules\BaseModules\v1\Auth\Repositories;

use App\Modules\BaseModules\v1\Auth\Contracts\AuthInterface;
use App\Modules\BaseModules\v1\Auth\Contracts\AuthRepositoryInterface;
use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\BaseModules\v1\UserFiscalYear\Models\UserFiscalYear;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Currency\Models\Currency;
use App\Services\TenantDatabaseManager;
use App\Services\TenantProvisioner;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthRepository implements AuthInterface, AuthRepositoryInterface
{
    public function __construct(
        private TenantProvisioner $provisioner,
        private TenantDatabaseManager $tenants,
    ) {}

    public function login(array $data): array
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
            return ['error' => ['message' => 'Could not create token'], 'status' => 500];
        }

        $user = User::query()
            ->with('tenant')
            ->find(JWTAuth::user()->getKey());

        $boundDomain = $this->resolveBoundDomain($user);

        if ($user && $boundDomain) {
            $originalDomain = $user->domain;
            $user->domain = $boundDomain;
            $token = JWTAuth::fromUser($user);
            $user->domain = $originalDomain;
        }

        return [
            'user' => $this->userPayload($user),
            'tenant' => $this->tenantPayload($user?->tenant, $user?->domain),
            'token' => $token,
            ...$this->authContextPayload($user),
            'status' => 200,
        ];
    }

    public function register(array $data): array
    {
        $name = (string) ($data['name'] ?? '');
        $email = strtolower((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $tenantName = trim((string) ($data['tenantName'] ?? '')) ?: $name;
        $slugInput = trim(strtolower((string) ($data['tenantSlug'] ?? '')));
        $slug = $slugInput !== '' ? $slugInput : $this->uniqueTenantSlug($tenantName);

        $reserved = array_map('strtolower', (array) config('platform.reserved_subdomains', []));

        if (in_array($slug, $reserved, true) || Company::query()->where('slug', $slug)->orWhere('subdomain', $slug)->exists()) {
            throw ValidationException::withMessages([
                'tenantSlug' => ['The tenant slug has already been taken.'],
            ]);
        }

        $domainInput = trim(strtolower((string) ($data['domain'] ?? '')));
        $domain = $domainInput !== ''
            ? $domainInput
            : $slug.'.'.strtolower((string) config('platform.domain', 'localhost'));

        if (Company::query()->where('domain', $domain)->orWhere('subdomain', $domain)->exists()) {
            throw ValidationException::withMessages([
                'domain' => ['The domain has already been taken.'],
            ]);
        }

        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'domain' => $domain,
            'role' => 'admin',
        ]);

        $tenant = Company::query()->create([
            'tenant_id' => $user->id,
            'name' => $tenantName,
            'code' => strtoupper(Str::slug($tenantName, '')) ?: 'TENANT',
            'slug' => $slug,
            'subdomain' => $slug,
            'domain' => $domain,
            'schema_name' => 'public',
            'currency_id' => Currency::query()->where('code', 'USD')->value('id'),
            'status' => 'active',
            'owner_name' => $name,
            'owner_email' => $email,
            'fiscal_year' => null,
            'settings' => [],
        ]);

        $user->domain = $domain;
        $user->save();

        $token = JWTAuth::fromUser($user);

        return [
            'user' => $this->userPayload($user),
            'tenant' => $this->tenantPayload($tenant, $domain, null, null),
            'token' => $token,
            'domain' => $domain,
            'domainUrl' => $this->provisioner->domainUrl($domain),
            'database' => null,
            ...$this->authContextPayload($user),
            'status' => 201,
        ];
    }

    private function resolveBoundDomain(?User $user): ?string
    {
        $request = request();
        $company = $request->attributes->get('tenant_company');

        if (! $company instanceof Company) {
            $domainHeader = strtolower(trim((string) $request->header('X-Tenant-Domain', '')));
            $candidates = array_values(array_unique(array_filter([
                $domainHeader,
                (string) preg_replace('/\.localhost$/i', '', $domainHeader),
            ])));

            if ($candidates !== []) {
                $company = Company::query()
                    ->whereIn('domain', $candidates)
                    ->where('status', 'active')
                    ->first();
            }
        }

        if (! $company instanceof Company) {
            $slug = strtolower(trim((string) $request->header('X-Tenant-Slug', '')));

            if ($slug !== '') {
                $company = Company::query()
                    ->where('status', 'active')
                    ->where(function ($query) use ($slug) {
                        $query->where('slug', $slug)
                            ->orWhere('subdomain', $slug)
                            ->orWhere('domain', $slug);
                    })
                    ->first();
            }
        }

        if ($company instanceof Company && $company->domain) {
            return strtolower((string) $company->domain);
        }

        return $user?->domain ? strtolower((string) $user->domain) : null;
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

    public function me(): array
    {
        $authUser = auth('jwt')->user();

        if (! $authUser) {
            return ['error' => ['message' => 'Unauthenticated.'], 'status' => 401];
        }

        $user = User::query()
            ->with('tenant')
            ->find($authUser->getAuthIdentifier());

        if (! $user) {
            return ['error' => ['message' => 'Unauthenticated.'], 'status' => 401];
        }

        return [
            'user' => $this->userPayload($user),
            'tenant' => $this->tenantPayload($user->tenant, $user->domain),
            ...$this->authContextPayload($user),
            'status' => 200,
        ];
    }

    public function updateProfile(array $data): array
    {
        $authUser = auth('jwt')->user();

        if (! $authUser) {
            return ['error' => ['message' => 'Unauthenticated.'], 'status' => 401];
        }

        $user = User::query()->find($authUser->getAuthIdentifier());

        if (! $user) {
            return ['error' => ['message' => 'Unauthenticated.'], 'status' => 401];
        }

        $user->name = trim((string) ($data['name'] ?? $user->name));
        $user->email = strtolower(trim((string) ($data['email'] ?? $user->email)));
        $user->save();

        return [
            'message' => 'Profile updated successfully.',
            'user' => $this->userPayload($user),
            'status' => 200,
        ];
    }

    public function updateAvatar(UploadedFile $file): array
    {
        $authUser = auth('jwt')->user();

        if (! $authUser) {
            return ['error' => ['message' => 'Unauthenticated.'], 'status' => 401];
        }

        $user = User::query()->find($authUser->getAuthIdentifier());

        if (! $user) {
            return ['error' => ['message' => 'Unauthenticated.'], 'status' => 401];
        }

        $disk = Storage::disk('public');

        if ($user->avatar && $disk->exists($user->avatar)) {
            $disk->delete($user->avatar);
        }

        $path = $file->store('avatars/'.$user->id, 'public');
        $user->avatar = $path;
        $user->save();

        return [
            'message' => 'Profile image updated successfully.',
            'user' => $this->userPayload($user),
            'status' => 200,
        ];
    }

    public function removeAvatar(): array
    {
        $authUser = auth('jwt')->user();

        if (! $authUser) {
            return ['error' => ['message' => 'Unauthenticated.'], 'status' => 401];
        }

        $user = User::query()->find($authUser->getAuthIdentifier());

        if (! $user) {
            return ['error' => ['message' => 'Unauthenticated.'], 'status' => 401];
        }

        if ($user->avatar) {
            $disk = Storage::disk('public');
            if ($disk->exists($user->avatar)) {
                $disk->delete($user->avatar);
            }
            $user->avatar = null;
            $user->save();
        }

        return [
            'message' => 'Profile image removed successfully.',
            'user' => $this->userPayload($user),
            'status' => 200,
        ];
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
        $user = JWTAuth::user();

        if (! $user) {
            return ['error' => ['message' => 'Unauthenticated.'], 'status' => 401];
        }

        if (! Hash::check($currentPassword, $user->password)) {
            return ['error' => ['message' => 'The current password is incorrect.'], 'status' => 422];
        }

        $user->password = $newPassword;
        $user->save();

        return ['message' => 'Password changed successfully.', 'status' => 200];
    }

    /**
     * Resolve the company fixed by the active subdomain and the user's saved
     * fiscal-year selection. The frontend uses this to block the app until a
     * fiscal year is chosen.
     *
     * @return array{company: array<string, mixed>|null, userFiscalYear: array<string, mixed>|null}
     */
    private function authContextPayload(?User $user): array
    {
        if (! $user?->tenant) {
            return ['company' => null, 'userFiscalYear' => null];
        }

        $domainCompany = request()->attributes->get('tenant_company');
        $company = null;
        $userFiscalYear = null;

        try {
            $this->tenants->configureFor(
                $user->tenant,
                $domainCompany?->id,
                null,
                (string) $user->getKey(),
                (string) $user->role,
            );

            $context = $this->tenants->current();
            $company = $context?->companyId
                ? Company::query()->find($context->companyId)
                : null;

            if ($company) {
                $selection = UserFiscalYear::query()
                    ->with('fiscal_year')
                    ->where('user_id', $user->getKey())
                    ->first();

                $fiscalYear = $selection?->fiscal_year;

                if ($fiscalYear && (string) $fiscalYear->company_id === (string) $company->id) {
                    $userFiscalYear = [
                        'id' => $selection->id,
                        'fiscalYearId' => $selection->fiscal_year_id,
                        'currentDate' => $selection->current_date?->toDateString(),
                        'fiscalYear' => [
                            'id' => $fiscalYear->id,
                            'name' => $fiscalYear->name,
                            'startDate' => $fiscalYear->start_date?->toDateString(),
                            'endDate' => $fiscalYear->end_date?->toDateString(),
                            'status' => $fiscalYear->status instanceof \BackedEnum
                                ? $fiscalYear->status->value
                                : $fiscalYear->status,
                        ],
                    ];
                }
            }
        } catch (\Throwable $exception) {
            // The tenant database may still be provisioning. The app will
            // show the fiscal-year prompt once the connection is available.
            report($exception);
        } finally {
            $this->tenants->reset();
        }

        return [
            'company' => $company ? [
                'id' => $company->id,
                'tenantId' => $company->tenant_id,
                'name' => $company->name,
                'code' => $company->code,
                'currency' => $company->currency_id
                    ? Currency::query()->where('id', $company->currency_id)->value('code')
                    : null,
            ] : null,
            'userFiscalYear' => $userFiscalYear,
        ];
    }

    private function userPayload(?User $user): ?array
    {
        if (! $user) {
            return null;
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'tenantId' => $user->tenantId,
            'avatar' => $user->avatar,
            'avatarUrl' => $user->avatar ? '/api/v1/auth/avatar/'.$user->id : null,
            'createdAt' => $user->created_at?->toISOString(),
        ];
    }

    private function tenantPayload(?Company $tenant, ?string $domain = null, ?string $domainUrl = null, ?string $database = null): ?array
    {
        if (! $tenant) {
            return null;
        }

        $primaryDomain = $domain;

        if (! $primaryDomain) {
            $primaryDomain = $tenant->subdomain;
        }

        $database ??= $tenant->database_name;

        return [
            'id' => $tenant->id,
            'name' => $tenant->name,
            'slug' => $tenant->slug,
            'subdomain' => $tenant->subdomain,
            'tenantDatabase' => $database,
            'schemaName' => $tenant->schema_name,
            'plan' => $tenant->plan,
            'status' => $tenant->status,
            'fiscalYear' => $tenant->fiscal_year,
            'ownerName' => $tenant->owner_name,
            'ownerEmail' => $tenant->owner_email,
            'domain' => $primaryDomain,
            'domainUrl' => $domainUrl ?: ($primaryDomain ? $this->provisioner->domainUrl($primaryDomain) : null),
            'createdAt' => $tenant->created_at?->toISOString(),
        ];
    }
}
