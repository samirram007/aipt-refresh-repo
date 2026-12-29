<?php

namespace App\Modules\CentralModule\v1\AppModule\Services;

use App\Modules\CentralModule\v1\AppModule\Contracts\AppModuleServiceInterface;
use App\Modules\CentralModule\v1\AppModule\Models\AppModule;
use App\Modules\CentralModule\v1\AppModule\Repositories\AppModuleRepository;
use App\Support\Crud\BaseService;

class AppModuleService extends BaseService implements AppModuleServiceInterface
{
    public function __construct(AppModuleRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getById(string $id): AppModule
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): AppModule
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): AppModule
    {
        return $this->repository->update($id, $data);
    }
}
