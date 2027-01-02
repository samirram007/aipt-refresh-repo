<?php

namespace App\Modules\TransactionModules\v1\VoucherEntry\Contracts;

use App\Modules\TransactionModules\v1\VoucherEntry\Models\VoucherEntry;
use Illuminate\Database\Eloquent\Collection;

interface VoucherEntryServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?VoucherEntry;

    public function getByVoucherId(string $voucherId): Collection;

    public function store(array $data): VoucherEntry;

    public function update(array $data, string $id): VoucherEntry;

    public function delete(string $id): bool;

    /**
     * @return array{voucherId: string, entryCount: int, debitTotal: float, creditTotal: float, difference: float, balanced: bool}
     */
    public function getVoucherBalance(string $voucherId): array;
}
