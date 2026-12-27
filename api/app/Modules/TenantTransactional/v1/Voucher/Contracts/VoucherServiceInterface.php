<?php

namespace App\Modules\TenantTransactional\v1\Voucher\Contracts;

use App\Modules\TenantTransactional\v1\Voucher\Models\Voucher;
use Illuminate\Database\Eloquent\Collection;

interface VoucherServiceInterface
{
    public function getAll(): Collection;

    public function getByModule(string $module): Collection;

    public function getByVoucherType(int $voucherTypeId): Collection;

    public function getById(string $id): ?Voucher;

    public function store(array $data): Voucher;

    public function update(array $data, string $id): Voucher;

    public function delete(string $id): bool;

    public function attachLedgerInfo(Voucher $voucher): Voucher;
}
