<?php

namespace App\Modules\CentralModule\v1\AppModule\Contracts;

use App\Modules\CentralModule\v1\AppModule\Models\AppModule;
use Illuminate\Database\Eloquent\Collection;

interface AppModuleServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?AppModule;

    public function store(array $data): AppModule;

    public function update(array $data, string $id): AppModule;

    public function delete(string $id): bool;
}
