<?php

namespace App\Modules\TenantTransactional\v1\VoucherParty\Services;

use App\Modules\TenantTransactional\v1\VoucherParty\Contracts\VoucherPartyServiceInterface;
use App\Modules\TenantTransactional\v1\VoucherParty\Models\VoucherParty;
use Illuminate\Database\Eloquent\Collection;

class VoucherPartyService implements VoucherPartyServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return VoucherParty::with($this->resource)->get();
    }

    public function getById(string $id): ?VoucherParty
    {
        return VoucherParty::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): VoucherParty
    {

        return VoucherParty::create($data);
    }

    public function update(array $data, string $id): VoucherParty
    {
        $record = VoucherParty::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = VoucherParty::findOrFail($id);

        return $record->delete();
    }
}
