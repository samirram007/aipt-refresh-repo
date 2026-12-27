<?php

namespace App\Modules\CentralModule\v1\GstRegistrationType\Contracts;

use App\Modules\CentralModule\v1\GstRegistrationType\Models\GstRegistrationType;
use Illuminate\Database\Eloquent\Collection;

interface GstRegistrationTypeServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?GstRegistrationType;

    public function store(array $data): GstRegistrationType;

    public function update(array $data, string $id): GstRegistrationType;

    public function delete(string $id): bool;
}
