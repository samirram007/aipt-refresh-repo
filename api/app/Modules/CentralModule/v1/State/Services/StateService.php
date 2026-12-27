<?php

namespace App\Modules\CentralModule\v1\State\Services;

use App\Modules\CentralModule\v1\State\Contracts\StateServiceInterface;
use App\Modules\CentralModule\v1\State\Models\State;
use Illuminate\Database\Eloquent\Collection;

class StateService implements StateServiceInterface
{
    protected $resource = ['country'];

    public function getAll(): Collection
    {
        return State::with($this->resource)->get();
    }

    public function getById(string $id): ?State
    {
        return State::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): State
    {
        return State::create($data);
    }

    public function update(array $data, string $id): State
    {
        $record = State::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = State::findOrFail($id);

        return $record->delete();
    }
}
