<?php

namespace App\Modules\TenantTransactional\v1\VoucherNo\Contracts;

use App\Modules\TenantTransactional\v1\VoucherNo\Models\VoucherNo;
use Illuminate\Database\Eloquent\Collection;

interface VoucherNoServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?VoucherNo;

    public function store(array $data): VoucherNo;

    public function update(array $data, string $id): VoucherNo;

    public function delete(string $id): bool;

    public function getVoucherNo(int $voucher_type_id, int $company_id, int $branch_id, int $fiscal_year_id): ?string;
}
