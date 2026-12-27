<?php

namespace App\Modules\TenantModules\v1\AccountGroup\Services;

use App\Modules\TenantModules\v1\AccountGroup\Contracts\AccountGroupServiceInterface;
use App\Modules\TenantModules\v1\AccountGroup\Models\AccountGroup;
use Illuminate\Database\Eloquent\Collection;

class AccountGroupService implements AccountGroupServiceInterface
{
    protected $resource = ['account_nature'];

    public function getAll(): Collection
    {
        $data = AccountGroup::with($this->resource)->get();

        // dd($data);
        return $data;
    }

    public function getById(string $id): ?AccountGroup
    {
        // dd(AccountGroup::findOrFail($id));
        return AccountGroup::findOrFail($id);
    }

    public function store(array $data): AccountGroup
    {
        return AccountGroup::create($data);
    }

    public function update(array $data, string $id): AccountGroup
    {

        $record = AccountGroup::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = AccountGroup::findOrFail($id);

        return $record->delete();
    }

    public function getCurrentLiabilityGroups(): Collection
    {
        $data = AccountGroup::with($this->resource)
            ->where('id', 20002)
            ->orWhere('parent_id', 20002)
            ->orderBy('name')->get();

        // dd($data);
        return $data;
    }
}
