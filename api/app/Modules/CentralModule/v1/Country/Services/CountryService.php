<?php

namespace App\Modules\CentralModule\v1\Country\Services;

use App\Modules\CentralModule\v1\Country\Contracts\CountryServiceInterface;
use App\Modules\CentralModule\v1\Country\Models\Country;
use Illuminate\Database\Eloquent\Collection;

class CountryService implements CountryServiceInterface
{
    protected $resource = ['states'];

    public function getAll(): Collection
    {
        return Country::with($this->resource)->get();
    }

    public function getById(string $id): ?Country
    {
        return Country::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): Country
    {
        return Country::create($data);
    }

    public function update(array $data, string $id): Country
    {
        $record = Country::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Country::findOrFail($id);

        return $record->delete();
    }
}
