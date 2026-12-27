<?php

namespace App\Modules\CentralModule\v1\Platform\Services;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;
use Illuminate\Support\Str;

/**
 * Creates and updates companies that belong to a tenant organization.
 */
class CompanyService
{
    /**
     * Resolve a company that belongs to the tenant, or stop the request.
     */
    public function assertAccessible(string $organizationId, ?string $companyId): PlatformCompany
    {
        if ($companyId === null || $companyId === '') {
            abort(422, 'Company is required.');
        }

        $company = PlatformCompany::query()
            ->where('company_id', $organizationId)
            ->where('id', $companyId)
            ->where('is_active', true)
            ->first();

        if (! $company) {
            abort(403, 'Company is not accessible for this tenant.');
        }

        return $company;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(Company $organization, array $data): PlatformCompany
    {
        $code = $this->normalizeCode((string) $data['code']);

        if (PlatformCompany::query()
            ->where('company_id', $organization->id)
            ->where('code', $code)
            ->exists()) {
            abort(422, 'The company code has already been taken.');
        }

        return PlatformCompany::query()->create([
            'company_id' => $organization->id,
            'name' => (string) $data['name'],
            'code' => $code,
            'currency' => strtoupper((string) ($data['currency'] ?? 'USD')),
            'is_active' => (bool) ($data['isActive'] ?? true),
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(PlatformCompany $company, array $data): PlatformCompany
    {
        if (array_key_exists('name', $data)) {
            $company->name = (string) $data['name'];
        }

        if (array_key_exists('currency', $data)) {
            $company->currency = strtoupper((string) $data['currency']);
        }

        if (array_key_exists('isActive', $data)) {
            $company->is_active = (bool) $data['isActive'];
        }

        $company->save();

        return $company->fresh();
    }

    public function normalizeCode(string $code): string
    {
        return Str::upper(trim($code));
    }
}
