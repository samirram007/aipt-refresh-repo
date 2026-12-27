<?php

namespace App\Modules\TenantModules\v1\AccountNature\Services;

use App\Modules\TenantModules\v1\AccountNature\Contracts\AccountNatureServiceInterface;
use App\Modules\TenantModules\v1\AccountNature\Models\AccountNature;
use Illuminate\Database\Eloquent\Collection;

class AccountNatureService implements AccountNatureServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return AccountNature::with($this->resource)->get();
    }

    public function getById(string $id): ?AccountNature
    {
        return AccountNature::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): AccountNature
    {
        return AccountNature::create($data);
    }

    public function update(array $data, string $id): AccountNature
    {
        $record = AccountNature::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = AccountNature::findOrFail($id);

        return $record->delete();
    }
}
