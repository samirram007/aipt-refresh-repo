<?php

namespace App\Modules\TenantModules\v1\Shift\Services;

use App\Modules\TenantModules\v1\Shift\Contracts\ShiftServiceInterface;
use App\Modules\TenantModules\v1\Shift\Models\Shift;
use Illuminate\Database\Eloquent\Collection;

class ShiftService implements ShiftServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return Shift::with($this->resource)->get();
    }

    public function getById(string $id): ?Shift
    {
        return Shift::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): Shift
    {
        return Shift::create($data);
    }

    public function update(array $data, string $id): Shift
    {
        $record = Shift::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Shift::findOrFail($id);

        return $record->delete();
    }
}
