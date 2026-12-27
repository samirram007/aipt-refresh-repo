<?php

namespace App\Modules\CentralModule\v1\Country\Contracts;

use App\Modules\CentralModule\v1\Country\Models\Country;
use Illuminate\Database\Eloquent\Collection;

interface CountryServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Country;

    public function store(array $data): Country;

    public function update(array $data, string $id): Country;

    public function delete(string $id): bool;
}
