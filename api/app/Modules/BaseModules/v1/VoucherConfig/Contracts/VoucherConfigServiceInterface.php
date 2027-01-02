<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Contracts;

use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClass;
use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;

interface VoucherConfigServiceInterface
{
    public function create(VoucherType $voucherType, ?string $companyId, array $data, ?string $userId = null): VoucherClass;

    public function update(VoucherClass $class, array $data, ?string $userId = null): VoucherClass;

    public function clone(VoucherClass $class, array $data, ?string $userId = null): VoucherClass;

    public function setDefault(VoucherClass $class, ?string $userId = null): VoucherClass;

    public function defaultClassFor(VoucherType $voucherType, ?string $companyId = null): ?VoucherClass;

    public function delete(VoucherClass $class, ?string $userId = null): bool;
}
