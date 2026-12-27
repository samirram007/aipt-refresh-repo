<?php

namespace App\Modules\TenantModules\v1\VoucherCategory\Contracts;

use App\Modules\TenantModules\v1\VoucherCategory\Models\VoucherCategory;
use Illuminate\Database\Eloquent\Collection;

interface VoucherCategoryServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?VoucherCategory;

    public function store(array $data): VoucherCategory;

    public function update(array $data, string $id): VoucherCategory;

    public function delete(string $id): bool;
}
