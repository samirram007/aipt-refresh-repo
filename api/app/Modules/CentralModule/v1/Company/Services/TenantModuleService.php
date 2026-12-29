<?php

namespace App\Modules\CentralModule\v1\Company\Services;

use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Modules\CentralModule\v1\Company\Models\CompanyModule;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Module activation for the signed-in tenant. A tenant user can enable or
 * disable a module for the tenant and all of its companies. Sending a new
 * module key adds that module.
 */
class TenantModuleService
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function list(Company $tenant): array
    {
        $records = CompanyModule::query()
            ->whereIn('company_id', $this->companyIds($tenant))
            ->get();

        $keys = collect(array_keys((array) config('platform.module_labels', [])))
            ->merge($records->pluck('module'))
            ->filter(fn ($key) => is_string($key) && $key !== '')
            ->unique()
            ->values();

        return $keys
            ->map(fn (string $module) => $this->payload($module, $records))
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public function update(Company $tenant, string $module, bool $enabled): array
    {
        $module = strtolower(trim($module));
        $companyIds = $this->companyIds($tenant);

        foreach ($companyIds as $companyId) {
            CompanyModule::query()->updateOrCreate(
                [
                    'company_id' => $companyId,
                    'module' => $module,
                ],
                [
                    'is_enabled' => $enabled,
                ],
            );
        }

        $records = CompanyModule::query()
            ->whereIn('company_id', $companyIds)
            ->where('module', $module)
            ->get();

        return $this->payload($module, $records);
    }

    /**
     * @return array<int, string>
     */
    private function companyIds(Company $tenant): array
    {
        return collect([$tenant->id])
            ->merge($tenant->companies()->pluck('id'))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(string $module, Collection $records): array
    {
        $rows = $records->where('module', $module);

        return [
            'key' => $module,
            'label' => (string) config('platform.module_labels.'.$module, Str::headline($module)),
            'enabled' => $rows->isNotEmpty() && $rows->contains(fn ($row) => (bool) $row->is_enabled),
            'default' => in_array($module, (array) config('platform.default_modules', []), true),
        ];
    }
}
