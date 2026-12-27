<?php

namespace App\Modules\TenantModules\v1\VoucherClassification\Contracts;

use App\Modules\TenantModules\v1\VoucherClassification\Models\VoucherClassification;
use Illuminate\Database\Eloquent\Collection;

interface VoucherClassificationServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?VoucherClassification;

    public function store(array $data): VoucherClassification;

    public function update(array $data, string $id): VoucherClassification;

    public function delete(string $id): bool;
}
