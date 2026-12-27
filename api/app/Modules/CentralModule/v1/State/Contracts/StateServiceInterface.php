<?php

namespace App\Modules\CentralModule\v1\State\Contracts;

use App\Modules\CentralModule\v1\State\Models\State;
use Illuminate\Database\Eloquent\Collection;

interface StateServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?State;

    public function store(array $data): State;

    public function update(array $data, string $id): State;

    public function delete(string $id): bool;
}
