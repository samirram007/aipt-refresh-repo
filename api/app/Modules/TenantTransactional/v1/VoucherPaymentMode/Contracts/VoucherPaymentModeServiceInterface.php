<?php

namespace App\Modules\TenantTransactional\v1\VoucherPaymentMode\Contracts;

use App\Modules\TenantTransactional\v1\VoucherPaymentMode\Models\VoucherPaymentMode;
use Illuminate\Database\Eloquent\Collection;

interface VoucherPaymentModeServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?VoucherPaymentMode;

    public function store(array $data): VoucherPaymentMode;

    public function update(array $data, string $id): VoucherPaymentMode;

    public function delete(string $id): bool;
}
