<?php

namespace App\Modules\BaseModules\v1\Transporter\Contracts;

use App\Modules\BaseModules\v1\Transporter\Models\Transporter;
use Illuminate\Database\Eloquent\Collection;

interface TransporterServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): ?Transporter;

    public function store(array $data): Transporter;

    public function update(array $data, string $id): Transporter;

    public function delete(string $id): bool;
}
