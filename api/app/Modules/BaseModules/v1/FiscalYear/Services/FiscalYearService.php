<?php

namespace App\Modules\BaseModules\v1\FiscalYear\Services;

use App\Modules\BaseModules\v1\FiscalYear\Contracts\FiscalYearServiceInterface;
use App\Modules\BaseModules\v1\FiscalYear\Models\FiscalYear;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Services\TenantProvisioner;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Collection;

class FiscalYearService implements FiscalYearServiceInterface
{
    protected $resource = ['company'];

    public function __construct(private TenantProvisioner $provisioner) {}

    public function getAll(): Collection
    {
        $query = FiscalYear::with($this->resource);
        $context = app()->bound(TenantContext::class) ? app(TenantContext::class) : null;

        if ($context?->companyId) {
            $query->where('company_id', $context->companyId);
        }

        return $query->orderByDesc('start_date')->get();
    }

    public function getById(string $id): ?FiscalYear
    {
        return FiscalYear::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): FiscalYear
    {
        $context = app()->bound(TenantContext::class) ? app(TenantContext::class) : null;
        $company = ! empty($context?->companyId)
            ? Company::query()->find($context->companyId)
            : null;

        if (! $company && ! empty($data['company_id'])) {
            $company = Company::query()->find($data['company_id']);
        }

        if (! $company && ! empty($context?->tenantId)) {
            $company = Company::query()
                ->where('tenant_id', $context->tenantId)
                ->orderByDesc('created_at')
                ->first();
        }

        if (! $company) {
            abort(422, 'Company is required to create a fiscal year.');
        }

        $tenant = $company->tenant_id
            ? Company::query()->find($company->tenant_id)
            : $company;
        $tenant ??= $company;

        $startDate = (string) $data['start_date'];
        $endDate = (string) ($data['end_date'] ?? $startDate);
        $year = (int) date('Y', strtotime($startDate));
        $name = trim((string) ($data['name'] ?? '')) ?: 'FY '.$year;
        $status = in_array((string) ($data['status'] ?? 'active'), ['inactive', 'closed'], true)
            ? 'closed'
            : 'open';
        $isActive = $status !== 'closed';

        $record = $this->provisioner->provisionFiscalYear(
            $tenant,
            $company,
            $year,
            $status,
            $isActive,
            $startDate,
            $endDate,
            $name,
        );

        return $record->load($this->resource);
    }

    public function update(array $data, string $id): FiscalYear
    {
        // dd($data);
        $record = FiscalYear::findOrFail($id);
        $record->update($data);
        $record->fresh();

        return $record->load($this->resource);
    }

    public function delete(string $id): bool
    {
        $record = FiscalYear::findOrFail($id);

        return $record->delete();
    }
}
