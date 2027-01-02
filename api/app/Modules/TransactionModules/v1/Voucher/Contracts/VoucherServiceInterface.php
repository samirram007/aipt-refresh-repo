<?php

namespace App\Modules\TransactionModules\v1\Voucher\Contracts;

use App\Modules\TransactionModules\v1\Voucher\Models\Voucher;
use Illuminate\Database\Eloquent\Collection;

interface VoucherServiceInterface
{
    public function getAll(): Collection;

    public function getByModule(string $module): Collection;

    public function getByVoucherType(string $voucherTypeId): Collection;

    public function getById(string $id): ?Voucher;

    public function store(array $data): Voucher;

    public function update(array $data, string $id): Voucher;

    public function delete(string $id): bool;

    public function attachLedgerInfo(Voucher $voucher): Voucher;

    public function getOpeningStockVoucherType(): array;

    public function getOpeningStockStatus(): array;

    public function getPreviousYearClosingStock(): array;

    public function stockMovements(array $filters = []): \Illuminate\Support\Collection;
}
