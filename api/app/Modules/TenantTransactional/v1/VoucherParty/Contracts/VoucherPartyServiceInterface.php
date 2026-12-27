<?php

namespace App\Modules\TenantTransactional\v1\VoucherParty\Contracts;

use App\Modules\TenantTransactional\v1\VoucherParty\Models\VoucherParty;
use Illuminate\Database\Eloquent\Collection;

interface VoucherPartyServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?VoucherParty;

    public function store(array $data): VoucherParty;

    public function update(array $data, string $id): VoucherParty;

    public function delete(string $id): bool;
}
