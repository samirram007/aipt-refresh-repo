<?php

namespace App\Modules\CentralModule\v1\Company\Services;

use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Company\Contracts\CompanyServiceInterface;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Currency\Models\Currency;
use App\Services\TenantProvisioner;
use Illuminate\Support\Str;

/**
 * Creates and updates companies that belong to a tenant tenant.
 */
class CompanyService implements CompanyServiceInterface
{
    public function __construct(private TenantProvisioner $provisioner, private CompanyDomainService $domains) {}

    /**
     * Resolve a company that belongs to the tenant, or stop the request.
     */
    public function assertAccessible(string $tenantId, ?string $companyId): Company
    {
        if ($companyId === null || $companyId === '') {
            abort(422, 'Company is required.');
        }

        $company = Company::query()
            ->where('tenant_id', $tenantId)
            ->where('id', $companyId)
            ->where('status', 'active')
            ->first();

        if (! $company) {
            abort(403, 'Company is not accessible for this tenant.');
        }

        return $company;
    }

    /**
     * Payload for a tenant company.
     *
     * @return array<string, mixed>
     */
    public function companyPayload(Company $company): array
    {
        $fiscalYears = $company->relationLoaded('fiscalYears')
            ? $company->fiscalYears
            : $company->fiscalYears()->orderBy('start_date')->get();

        $domains = $this->domains->companyDomainsPayload($company);

        return [
            'id' => $company->id,
            'tenantId' => $company->tenant_id,
            'name' => $company->name,
            'code' => $company->code,
            'currency' => $this->currencyCode($company->currency_id),
            'isActive' => (string) $company->status !== 'inactive',
            'subdomain' => $company->subdomain,
            'domain' => $company->domain ?: ($domains[0]['domain'] ?? $company->subdomain),
            'domains' => $domains,
            'fiscalYears' => $fiscalYears
                ->map(fn ($fiscalYear) => [
                    'id' => $fiscalYear->id,
                    'name' => $fiscalYear->name,
                    'startDate' => $fiscalYear->start_date?->toDateString(),
                    'endDate' => $fiscalYear->end_date?->toDateString(),
                    'status' => $fiscalYear->status instanceof \BackedEnum
                        ? $fiscalYear->status->value
                        : $fiscalYear->status,
                ])
                ->values()
                ->all(),
            'createdAt' => $company->created_at?->toISOString(),
            'updatedAt' => $company->updated_at?->toISOString(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(Company $tenant, array $data, ?User $actingUser = null): Company
    {
        $code = $this->normalizeCode((string) $data['code']);
        $subdomain = $this->resolveSubdomain($tenant, $data, $code);

        $requestedDomain = isset($data['domain']) && trim((string) $data['domain']) !== ''
            ? (string) $data['domain']
            : $this->domains->defaultCompanyDomain($tenant, $subdomain);
        $companyDomain = $this->domains->validateCompanyDomain($tenant, $requestedDomain);

        if (Company::query()
            ->where('tenant_id', $tenant->id)
            ->where('code', $code)
            ->exists()) {
            abort(422, 'The company code has already been taken.');
        }

        $slug = $this->resolveSlug((string) $data['name']);
        $name = $this->resolveName((string) $data['name']);

        $company = Company::query()->create([
            'tenant_id' => $tenant->id,
            'name' => $name,
            'code' => $code,
            'slug' => $slug,
            'schema_name' => $subdomain,
            'subdomain' => $subdomain,
            'domain' => $companyDomain,
            'currency_id' => $this->currencyId($data['currency'] ?? 'USD'),
            'status' => ($data['isActive'] ?? true) ? 'active' : 'inactive',
        ]);

        try {
            $this->provisioner->provisionCompany(
                $tenant,
                $company,
                isset($data['fiscalYear']) ? (int) $data['fiscalYear'] : null,
                $data['startDate'] ?? null,
                $data['endDate'] ?? null,
                $this->resolveOwner($tenant, $actingUser),
                (string) ($data['timezone'] ?? 'Asia/Kolkata'),
            );

        } catch (\Throwable $exception) {
            $company->delete();

            throw $exception;
        }

        return $company->fresh(['fiscalYears']);
    }

    private function resolveSubdomain(Company $tenant, array $data, string $code): string
    {
        $requested = strtolower(trim((string) ($data['subdomain'] ?? '')));

        if ($requested !== '') {
            if (Company::query()->where('subdomain', $requested)->exists()) {
                abort(422, 'The company subdomain has already been taken.');
            }

            return $requested;
        }

        $base = Str::slug($code) !== '' ? Str::slug($code) : Str::lower($code);
        $subdomain = $base;
        $suffix = 2;

        while (Company::query()->where('subdomain', $subdomain)->exists()) {
            $subdomain = $base.'-'.$suffix;
            $suffix++;
        }

        return $subdomain;
    }

    private function resolveSlug(string $name): string
    {
        $base = Str::slug($name) !== '' ? Str::slug($name) : Str::lower($name);
        $slug = $base;
        $suffix = 2;

        while (Company::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    private function resolveName(string $name): string
    {
        $base = $name;
        $candidate = $base;
        $suffix = 2;

        while (Company::query()->where('name', $candidate)->exists()) {
            $candidate = $base.' '.$suffix;
            $suffix++;
        }

        return $candidate;
    }

    private function resolveOwner(Company $tenant, ?User $actingUser): User
    {
        if ($actingUser !== null) {
            return $actingUser;
        }

        if ($tenant->tenant_id !== null) {
            $owner = User::query()->find($tenant->tenant_id);

            if ($owner !== null) {
                return $owner;
            }
        }

        if ($tenant->owner_email !== null) {
            $owner = User::query()->where('email', $tenant->owner_email)->first();

            if ($owner !== null) {
                return $owner;
            }
        }

        return User::query()->where('domain', $tenant->subdomain)->firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Company $company, array $data): Company
    {
        if (array_key_exists('name', $data)) {
            $company->name = (string) $data['name'];
        }

        if (array_key_exists('currency', $data)) {
            $company->currency_id = $this->currencyId($data['currency']);
        }

        if (array_key_exists('isActive', $data)) {
            $company->status = $data['isActive'] ? 'active' : 'inactive';
        }

        $company->save();

        return $company->fresh();
    }

    public function normalizeCode(string $code): string
    {
        return Str::upper(trim($code));
    }

    private function currencyId(?string $code): ?string
    {
        $code = Str::upper(trim((string) ($code ?: 'USD')));

        return Currency::query()->where('code', $code)->value('id');
    }

    private function currencyCode(?string $currencyId): ?string
    {
        if ($currencyId === null) {
            return null;
        }

        return Currency::query()->where('id', $currencyId)->value('code') ?? $currencyId;
    }
}
