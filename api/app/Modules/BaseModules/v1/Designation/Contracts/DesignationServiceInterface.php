<?php

namespace App\Modules\BaseModules\v1\Designation\Contracts;

use App\Modules\BaseModules\v1\Designation\Models\Designation;
use Illuminate\Database\Eloquent\Collection;

interface DesignationServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Designation;

    public function store(array $data): Designation;

    public function update(array $data, string $id): Designation;

    public function delete(string $id): bool;
}
