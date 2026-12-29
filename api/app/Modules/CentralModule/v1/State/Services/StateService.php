<?php

namespace App\Modules\CentralModule\v1\State\Services;

use App\Modules\CentralModule\v1\State\Contracts\StateServiceInterface;
use App\Modules\CentralModule\v1\State\Models\State;
use App\Modules\CentralModule\v1\State\Repositories\StateRepository;
use App\Support\Crud\BaseService;

class StateService extends BaseService implements StateServiceInterface
{
    public function __construct(StateRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getById(string $id): State
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): State
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): State
    {
        return $this->repository->update($id, $data);
    }
}
