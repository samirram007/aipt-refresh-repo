<?php

namespace App\Modules\TenantTransactional\v1\VoucherEntry\Services;

use App\Modules\TenantTransactional\v1\VoucherEntry\Contracts\VoucherEntryServiceInterface;
use App\Modules\TenantTransactional\v1\VoucherEntry\Models\VoucherEntry;
use Illuminate\Database\Eloquent\Collection;

class VoucherEntryService implements VoucherEntryServiceInterface
{
    protected $resource = ['account_ledger'];

    public function getAll(): Collection
    {
        return VoucherEntry::with($this->resource)->get();
    }

    public function getById(string $id): ?VoucherEntry
    {
        return VoucherEntry::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): VoucherEntry
    {

        try {
            // code...
            $voucherEntry = VoucherEntry::create($data);
        } catch (\Throwable $th) {

            throw $th;
        }

        return $voucherEntry;
    }

    public function update(array $data, string $id): VoucherEntry
    {
        $record = VoucherEntry::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = VoucherEntry::findOrFail($id);

        return $record->delete();
    }
}
