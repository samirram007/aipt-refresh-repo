<?php

namespace App\Modules\TenantTransactional\v1\VoucherReference\Contracts;

use App\Modules\TenantTransactional\v1\VoucherReference\Models\VoucherReference;
use Illuminate\Database\Eloquent\Collection;

interface VoucherReferenceServiceInterface
{
    public function getAll(): Collection;

    public function getByVoucherId(int $voucherId): Collection;

    public function getByReferenceVoucherId(int $voucherId): Collection;

    public function getById(string $id): ?VoucherReference;

    public function store(array $data): VoucherReference;

    public function update(array $data, string $id): VoucherReference;

    public function delete(string $id): bool;
}
