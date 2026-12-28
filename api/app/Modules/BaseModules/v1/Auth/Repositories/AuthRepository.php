<?php

namespace App\Modules\BaseModules\v1\Auth\Repositories;

use App\Modules\BaseModules\v1\Auth\Contracts\AuthInterface;
use App\Modules\BaseModules\v1\Auth\DTOs\LoginDTO;
use App\Modules\BaseModules\v1\Auth\DTOs\RegisterDTO;
use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\BaseModules\v1\UserFiscalYear\Models\UserFiscalYear;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Models\TenantDomain;
use App\Services\TenantDatabaseManager;
use App\Services\TenantProvisioner;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthRepository implements AuthInterface
{
    public function __construct(
        private TenantProvisioner $provisioner,
        private TenantDatabaseManager $tenants,
    ) {}

    public function login(LoginDTO $loginDTO): array
    {
        $validator = Validator::make([
            'email' => $loginDTO->email,
            'password' => $loginDTO->password,
        ], [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return ['error' => $validator->errors()->toArray(), 'status' => 422];
        }

        try {
            if (! $token = JWTAuth::attempt([
                'email' => $loginDTO->email,
                'password' => $loginDTO->password,
            ])) {
                return ['error' => ['message' => 'Invalid credentials'], 'status' => 401];
            }
        } catch (JWTException) {
            return ['error' => ['message' => 'Could not create token'], 'status' => 500];
        }

        $user = User::query()
            ->with('organization.domains')
            ->find(JWTAuth::user()->getKey());

        return [
            'user' => $this->userPayload($user),
            'organization' => $this->organizationPayload($user?->organization),
            'token' => $token,
            ...$this->authContextPayload($user),
            'status' => 200,
        ];
    }

    public function register(RegisterDTO $registerDTO): array
    {
        $validator = Validator::make($registerDTO->toArray(), [
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'string', 'email', 'max:255',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (User::query()->where('email', $value)->exists()) {
                        $fail('The email has already been taken.');
                    }
                },
            ],
            'password' => ['required', 'string', 'min:6', 'same:passwordConfirmation'],
            'passwordConfirmation' => ['required', 'string'],
            'organizationName' => 'required|string|max:255',
            'organizationSlug' => [
                'required', 'string', 'max:63', 'regex:/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $slug = strtolower((string) $value);

                    if (in_array($slug, (array) config('platform.reserved_subdomains', []), true)) {
                        $fail('This subdomain is reserved.');

                        return;
                    }

                    if (Company::query()->where('slug', $slug)->orWhere('subdomain', $slug)->exists()) {
                        $fail('The organization slug has already been taken.');
                    }
                },
            ],
            'fiscalYear' => 'required|integer|min:2000|max:2100',
            'domain' => [
                'nullable', 'string', 'max:253',
                'regex:/^(?=.{1,253}$)([a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! $value) {
                        return;
                    }

                    $domain = strtolower((string) $value);

                    if (TenantDomain::query()->where('domain', $domain)->exists()) {
                        $fail('The domain has already been taken.');
                    }
                },
            ],
            'plan' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return ['error' => $validator->errors()->toArray(), 'status' => 422];
        }

        $slug = strtolower($registerDTO->organizationSlug);
        $fiscalYear = $registerDTO->fiscalYear ?: (int) date('Y');
        $database = $this->provisioner->databaseNameFor($slug);

        $organization = Company::query()->create([
            'name' => $registerDTO->organizationName,
            'slug' => $slug,
            'subdomain' => $slug,
            'schema_name' => 'public',
            'tenant_database' => $database,
            'fiscal_year' => $fiscalYear,
            'owner_email' => $registerDTO->email,
            'owner_name' => $registerDTO->name,
            'plan' => $registerDTO->plan ?: 'starter',
            'status' => 'provisioning',
        ]);

        $user = User::query()->create([
            'name' => $registerDTO->name,
            'email' => $registerDTO->email,
            'password' => Hash::make($registerDTO->password),
            'company_id' => $organization->id,
            'role' => 'admin',
        ]);

        try {
            $result = $this->provisioner->provision($organization, $user, [
                'fiscalYear' => $fiscalYear,
                'domain' => $registerDTO->domain,
            ]);
        } catch (\Throwable $exception) {
            $user->delete();
            $this->provisioner->deprovision($organization);
            $organization->delete();

            return [
                'error' => ['provisioning' => ['Unable to provision tenant: '.$exception->getMessage()]],
                'status' => 500,
            ];
        }

        $organization = $result['organization'];
        $domain = $result['domain'];
        $token = JWTAuth::fromUser($user);

        return [
            'token' => $token,
            'user' => $this->userPayload($user),
            'organization' => $this->organizationPayload($organization, $domain->domain, $result['domainUrl'], $result['database']),
            'domain' => $domain->domain,
            'domainUrl' => $result['domainUrl'],
            'database' => $result['database'],
            'status' => 201,
        ];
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
            ->with('organization.domains')
            ->find($authUser->getKey());

        if (! $user) {
            return ['error' => ['message' => 'Unauthenticated.'], 'status' => 401];
        }

        return [
            'user' => $this->userPayload($user),
            'organization' => $this->organizationPayload($user->organization),
            ...$this->authContextPayload($user),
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

    /**
     * Resolve the company fixed by the active subdomain and the user's saved
     * fiscal-year selection. The frontend uses this to block the app until a
     * fiscal year is chosen.
     *
     * @return array{company: array<string, mixed>|null, userFiscalYear: array<string, mixed>|null}
     */
    private function authContextPayload(?User $user): array
    {
        if (! $user?->organization) {
            return ['company' => null, 'userFiscalYear' => null];
        }

        $domainCompany = request()->attributes->get('tenant_company');
        $company = null;
        $userFiscalYear = null;

        try {
            $this->tenants->configureFor(
                $user->organization,
                $domainCompany?->id,
                null,
                (string) $user->getKey(),
                (string) $user->role,
            );

            $context = $this->tenants->current();
            $company = $context?->companyId
                ? PlatformCompany::query()->find($context->companyId)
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
                'organizationId' => $company->company_id,
                'name' => $company->name,
                'code' => $company->code,
                'currency' => $company->currency,
            ] : null,
            'userFiscalYear' => $userFiscalYear,
        ];
    }

    /**
     * @return array<string, mixed>
     */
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
            'organizationId' => $user->company_id,
            'createdAt' => $user->created_at?->toISOString(),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function organizationPayload(?Company $organization, ?string $domain = null, ?string $domainUrl = null, ?string $database = null): ?array
    {
        if (! $organization) {
            return null;
        }

        $primaryDomain = $domain;

        if (! $primaryDomain && $organization->relationLoaded('domains')) {
            $primaryDomain = $organization->domains->firstWhere('is_primary', true)?->domain;
        }

        $database ??= $organization->tenant_database;

        return [
            'id' => $organization->id,
            'name' => $organization->name,
            'slug' => $organization->slug,
            'subdomain' => $organization->subdomain,
            'tenantDatabase' => $database,
            'schemaName' => $organization->schema_name,
            'plan' => $organization->plan,
            'status' => $organization->status,
            'fiscalYear' => $organization->fiscal_year,
            'ownerName' => $organization->owner_name,
            'ownerEmail' => $organization->owner_email,
            'domain' => $primaryDomain,
            'domainUrl' => $domainUrl ?: ($primaryDomain ? $this->provisioner->domainUrl($primaryDomain) : null),
            'createdAt' => $organization->created_at?->toISOString(),
        ];
    }
}
