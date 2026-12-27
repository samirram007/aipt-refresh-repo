<?php

namespace App\Modules\CentralModule\v1\GstRegistrationType\Services;

use App\Modules\CentralModule\v1\GstRegistrationType\Contracts\GstRegistrationTypeServiceInterface;
use App\Modules\CentralModule\v1\GstRegistrationType\Models\GstRegistrationType;
use Illuminate\Database\Eloquent\Collection;

class GstRegistrationTypeService implements GstRegistrationTypeServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return GstRegistrationType::with($this->resource)->get();
    }

    public function getById(string $id): ?GstRegistrationType
    {
        return GstRegistrationType::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): GstRegistrationType
    {
        return GstRegistrationType::create($data);
    }

    public function update(array $data, string $id): GstRegistrationType
    {
        $record = GstRegistrationType::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = GstRegistrationType::findOrFail($id);

        return $record->delete();
    }
}
