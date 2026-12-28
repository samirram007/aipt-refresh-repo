<?php

namespace App\Modules\BaseModules\v1\FiscalYear\Services;

use App\Modules\BaseModules\v1\FiscalYear\Contracts\FiscalYearServiceInterface;
use App\Modules\BaseModules\v1\FiscalYear\Models\FiscalYear;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Collection;

class FiscalYearService implements FiscalYearServiceInterface
{
    protected $resource = ['company'];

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
        // dd($data);
        // $data['start_date'] = date('Y-m-d', strtotime($data['start_date']));
        // $data['end_date'] = date('Y-m-d', strtotime($data['end_date']));
        return FiscalYear::create($data);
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
