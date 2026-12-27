<?php

namespace App\Modules\CentralModule\v1\HsnSacCode\Contracts;

use App\Modules\CentralModule\v1\HsnSacCode\Models\HsnSacCode;
use Illuminate\Database\Eloquent\Collection;

interface HsnSacCodeServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?HsnSacCode;

    public function store(array $data): HsnSacCode;

    public function update(array $data, string $id): HsnSacCode;

    public function delete(string $id): bool;
}
