<?php

namespace App\Modules\CentralModule\v1\AppModule\Services;

use App\Modules\CentralModule\v1\AppModule\Contracts\AppModuleServiceInterface;
use App\Modules\CentralModule\v1\AppModule\Models\AppModule;
use Illuminate\Database\Eloquent\Collection;

class AppModuleService implements AppModuleServiceInterface
{
    protected $resource = ['app_module_features'];

    public function getAll(): Collection
    {
        return AppModule::with($this->resource)->get();
    }

    public function getById(string $id): ?AppModule
    {
        return AppModule::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): AppModule
    {
        return AppModule::create($data);
    }

    public function update(array $data, string $id): AppModule
    {
        $record = AppModule::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = AppModule::findOrFail($id);

        return $record->delete();
    }
}
