<?php

namespace App\Modules\CentralModule\v1\Currency\Services;

use App\Modules\CentralModule\v1\Currency\Contracts\CurrencyServiceInterface;
use App\Modules\CentralModule\v1\Currency\Models\Currency;
use Illuminate\Database\Eloquent\Collection;

class CurrencyService implements CurrencyServiceInterface
{
    public function getAll(): Collection
    {
        return Currency::all();
    }

    public function getById(string $id): Currency
    {
        return Currency::findOrFail($id);
    }

    public function store(array $data): Currency
    {
        return Currency::create($data);
    }

    public function update(array $data, string $id): Currency
    {
        $record = Currency::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Currency::findOrFail($id);

        return $record->delete();
    }
}
