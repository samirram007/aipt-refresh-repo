<?php

namespace App\Modules\TenantModules\v1\Designation\Services;

use App\Modules\TenantModules\v1\Designation\Contracts\DesignationServiceInterface;
use App\Modules\TenantModules\v1\Designation\Models\Designation;
use Illuminate\Database\Eloquent\Collection;

class DesignationService implements DesignationServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return Designation::with($this->resource)->get();
    }

    public function getById(string $id): ?Designation
    {
        return Designation::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): Designation
    {
        return Designation::create($data);
    }

    public function update(array $data, string $id): Designation
    {
        $record = Designation::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Designation::findOrFail($id);

        return $record->delete();
    }
}
