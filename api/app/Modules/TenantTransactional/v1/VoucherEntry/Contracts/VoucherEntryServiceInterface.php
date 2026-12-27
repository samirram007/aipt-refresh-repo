<?php

namespace App\Modules\TenantTransactional\v1\VoucherEntry\Contracts;

use App\Modules\TenantTransactional\v1\VoucherEntry\Models\VoucherEntry;
use Illuminate\Database\Eloquent\Collection;

interface VoucherEntryServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?VoucherEntry;

    public function store(array $data): VoucherEntry;

    public function update(array $data, string $id): VoucherEntry;

    public function delete(string $id): bool;
}
