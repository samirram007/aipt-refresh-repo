<?php

namespace App\Modules\TenantModules\v1\Vendor\Services;

use App\Modules\TenantModules\v1\Vendor\Contracts\VendorServiceInterface;
use App\Modules\TenantModules\v1\Vendor\Models\Vendor;
use Illuminate\Database\Eloquent\Collection;

class VendorService implements VendorServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return Vendor::with($this->resource)->get();
    }

    public function getById(string $id): ?Vendor
    {
        return Vendor::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): Vendor
    {
        return Vendor::create($data);
    }

    public function update(array $data, string $id): Vendor
    {
        $record = Vendor::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Vendor::findOrFail($id);

        return $record->delete();
    }
}
