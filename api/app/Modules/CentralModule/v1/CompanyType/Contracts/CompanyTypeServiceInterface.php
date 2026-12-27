<?php

namespace App\Modules\CentralModule\v1\CompanyType\Contracts;

use App\Modules\CentralModule\v1\CompanyType\Models\CompanyType;
use Illuminate\Database\Eloquent\Collection;

interface CompanyTypeServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): CompanyType;

    public function store(array $data): CompanyType;

    public function update(array $data, string $id): CompanyType;

    public function delete(string $id): bool;
}
