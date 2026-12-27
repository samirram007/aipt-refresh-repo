<?php

namespace App\Modules\CentralModule\v1\Currency\Contracts;

use App\Modules\CentralModule\v1\Currency\Models\Currency;
use Illuminate\Database\Eloquent\Collection;

interface CurrencyServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): Currency;

    public function store(array $data): Currency;

    public function update(array $data, string $id): Currency;

    public function delete(string $id): bool;
}
