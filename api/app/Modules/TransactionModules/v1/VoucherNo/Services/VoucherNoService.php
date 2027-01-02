<?php

namespace App\Modules\TransactionModules\v1\VoucherNo\Services;

use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use App\Modules\TransactionModules\v1\VoucherNo\Contracts\VoucherNoServiceInterface;
use App\Modules\TransactionModules\v1\VoucherNo\Models\VoucherNo;
use Illuminate\Database\Eloquent\Collection;

class VoucherNoService implements VoucherNoServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return VoucherNo::with($this->resource)->get();
    }

    public function getById(string $id): ?VoucherNo
    {
        return VoucherNo::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): VoucherNo
    {
        return VoucherNo::create($data);
    }

    public function update(array $data, string $id): VoucherNo
    {
        $record = VoucherNo::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = VoucherNo::findOrFail($id);

        return $record->delete();
    }

    public function getVoucherNo(string $voucher_type_id, string $company_id, string $fiscal_year_id, ?string $branch_id = null): ?string
    {
        $voucherNoRecord = VoucherNo::where('voucher_type_id', $voucher_type_id)
            ->where('company_id', $company_id)
            ->where('branch_id', $branch_id)
            ->where('fiscal_year_id', $fiscal_year_id)
            ->first();
        if ($voucherNoRecord) {
            $voucherNoRecord->current_no += 1;
            $voucherNoRecord->save();
        } else {
            $prefix = VoucherType::find($voucher_type_id)?->code ?? 'VCH';
            $voucherNoRecord = new VoucherNo([
                'prefix' => substr($prefix, 0, 4).'-',
                'voucher_type_id' => $voucher_type_id,
                'company_id' => $company_id,
                'branch_id' => $branch_id ?? null,
                'fiscal_year_id' => $fiscal_year_id,
                'starting_no' => 1,
                'current_no' => 1,
            ]);
            $voucherNoRecord->save();
        }

        return $voucherNoRecord ? $voucherNoRecord->prefix.$voucherNoRecord->current_no : null;
    }
}
