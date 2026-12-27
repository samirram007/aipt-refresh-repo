<?php

namespace App\Modules\TenantModules\v1\VoucherType\Contracts;

use App\Modules\TenantModules\v1\VoucherType\Models\VoucherType;
use Illuminate\Database\Eloquent\Collection;

interface VoucherTypeServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): VoucherType;

    public function store(array $data): VoucherType;

    public function update(array $data, string $id): VoucherType;

    public function delete(string $id): bool;
}
