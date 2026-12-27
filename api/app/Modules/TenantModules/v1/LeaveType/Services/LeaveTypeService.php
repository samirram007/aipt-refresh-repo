<?php

namespace App\Modules\TenantModules\v1\LeaveType\Services;

use App\Modules\TenantModules\v1\LeaveType\Contracts\LeaveTypeServiceInterface;
use App\Modules\TenantModules\v1\LeaveType\Models\LeaveType;
use Illuminate\Database\Eloquent\Collection;

class LeaveTypeService implements LeaveTypeServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return LeaveType::with($this->resource)->get();
    }

    public function getById(string $id): ?LeaveType
    {
        return LeaveType::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): LeaveType
    {
        return LeaveType::create($data);
    }

    public function update(array $data, string $id): LeaveType
    {
        $record = LeaveType::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = LeaveType::findOrFail($id);

        return $record->delete();
    }
}
