<?php

namespace App\Modules\CentralModule\v1\Platform\Services;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use App\Modules\CentralModule\v1\Company\Models\PlatformCompany;

/**
 * Application activation per company.
 */
class CompanyApplicationService
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function listForCompany(Company $organization, PlatformCompany $company): array
    {
        $companyModules = CompanyModule::query()
            ->where('company_id', $company->id)
            ->get()
            ->keyBy('module');

        $keys = collect(array_keys((array) config('platform.module_labels', [])))
            ->merge($companyModules->keys())
            ->unique()
            ->values();

        return $keys->map(function (string $module) use ($companyModules) {
            $companyModule = $companyModules->get($module);

            return [
                'module' => $module,
                'label' => (string) config('platform.module_labels.'.$module, ucfirst($module)),
                'companyEnabled' => $companyModule ? (bool) $companyModule->is_enabled : null,
                'effectiveEnabled' => $companyModule ? (bool) $companyModule->is_enabled : true,
            ];
        })->values()->all();
    }

    public function setEnabled(Company $organization, PlatformCompany $company, string $module, bool $enabled): CompanyModule
    {
        return CompanyModule::query()->updateOrCreate(
            ['company_id' => $company->id, 'module' => $module],
            [
                'tenant_id' => $organization->id,
                'is_enabled' => $enabled,
            ],
        );
    }

    /**
     * Null means "no company override", so the module is enabled by default.
     */
    public function companyOverride(PlatformCompany $company, string $module): ?bool
    {
        $record = CompanyModule::query()
            ->where('company_id', $company->id)
            ->where('module', $module)
            ->first();

        return $record ? (bool) $record->is_enabled : null;
    }

    public function isEnabled(Company $organization, PlatformCompany $company, string $module): bool
    {
        $companyModule = CompanyModule::query()
            ->where('company_id', $company->id)
            ->where('module', $module)
            ->first();

        return $companyModule ? (bool) $companyModule->is_enabled : true;
    }

    public function assertEnabled(Company $organization, PlatformCompany $company, string $module): void
    {
        if (! $this->isEnabled($organization, $company, $module)) {
            abort(403, "Module '{$module}' is not enabled for this company.");
        }
    }
}
