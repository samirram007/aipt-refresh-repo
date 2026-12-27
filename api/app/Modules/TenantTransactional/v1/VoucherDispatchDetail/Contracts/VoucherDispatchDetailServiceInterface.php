<?php

namespace App\Modules\TenantTransactional\v1\VoucherDispatchDetail\Contracts;

use App\Modules\TenantTransactional\v1\VoucherDispatchDetail\Models\VoucherDispatchDetail;
use Illuminate\Database\Eloquent\Collection;

interface VoucherDispatchDetailServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?VoucherDispatchDetail;

    public function store(array $data): VoucherDispatchDetail;

    public function update(array $data, string $id): VoucherDispatchDetail;

    public function delete(string $id): bool;
}
