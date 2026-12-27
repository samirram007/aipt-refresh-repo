<?php

namespace App\Modules\TenantTransactional\v1\ReceiptVoucher\Contracts;

use App\Modules\TenantTransactional\v1\ReceiptVoucher\Models\ReceiptVoucher;
use App\Modules\TenantTransactional\v1\Voucher\Models\Voucher;
use Illuminate\Database\Eloquent\Collection;

interface ReceiptVoucherServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?ReceiptVoucher;

    public function store(array $data): ReceiptVoucher;

    public function update(array $data, string $id): ReceiptVoucher;

    public function delete(string $id): bool;

    public function getFreightReceiptByFreightId(int $freight_id): Collection;

    public function storeFreightReceiptVoucher(array $data): Voucher;
}
