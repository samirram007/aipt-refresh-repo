<?php

namespace App\Modules\TransactionModules\v1\VoucherNo\Contracts;

use App\Modules\TransactionModules\v1\VoucherNo\Models\VoucherNo;
use Illuminate\Database\Eloquent\Collection;

interface VoucherNoServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?VoucherNo;

    public function store(array $data): VoucherNo;

    public function update(array $data, string $id): VoucherNo;

    public function delete(string $id): bool;

    public function getVoucherNo(string $voucher_type_id, string $company_id, string $fiscal_year_id, ?string $branch_id = null): ?string;
}
