<?php

namespace App\Modules\TenantModules\v1\LeaveType\Contracts;

use App\Modules\TenantModules\v1\LeaveType\Models\LeaveType;
use Illuminate\Database\Eloquent\Collection;

interface LeaveTypeServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?LeaveType;

    public function store(array $data): LeaveType;

    public function update(array $data, string $id): LeaveType;

    public function delete(string $id): bool;
}
