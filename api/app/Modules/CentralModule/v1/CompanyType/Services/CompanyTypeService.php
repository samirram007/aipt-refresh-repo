<?php

namespace App\Modules\CentralModule\v1\CompanyType\Services;

use App\Modules\CentralModule\v1\CompanyType\Contracts\CompanyTypeServiceInterface;
use App\Modules\CentralModule\v1\CompanyType\Models\CompanyType;
use Illuminate\Database\Eloquent\Collection;

class CompanyTypeService implements CompanyTypeServiceInterface
{
    protected $resource = ['companies'];

    public function getAll(): Collection
    {
        return CompanyType::with($this->resource)->get();
    }

    public function getById(string $id): CompanyType
    {
        return CompanyType::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): CompanyType
    {
        return CompanyType::create($data);
    }

    public function update(array $data, string $id): CompanyType
    {
        $record = CompanyType::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = CompanyType::findOrFail($id);

        return $record->delete();
    }
}
