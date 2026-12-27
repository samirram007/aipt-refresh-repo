<?php

namespace App\Modules\TenantModules\v1\Freight\Contracts;

use App\Modules\TenantModules\v1\Freight\Models\Freight;
use App\Modules\TenantTransactional\v1\Voucher\Models\Voucher;
use Illuminate\Database\Eloquent\Collection;

interface FreightServiceInterface
{
    public function getAll(): Collection;

    public function getDeliveryNote(): Collection;

    public function storage_unitWiseReport(): Collection;

    public function transporterWiseReport(): Collection;

    public function vehicleWiseReport(): Collection;

    public function voucherWiseReport(): Collection;

    public function billingPreferenceReport(): Collection;

    public function getById(string $id): ?Freight;

    public function store(array $data): Voucher;

    public function update(array $data, string $id): Freight;

    public function delete(string $id): bool;
}
