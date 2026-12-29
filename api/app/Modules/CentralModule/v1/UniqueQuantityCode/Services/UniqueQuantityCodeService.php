<?php

namespace App\Modules\CentralModule\v1\UniqueQuantityCode\Services;

use App\Modules\CentralModule\v1\UniqueQuantityCode\Contracts\UniqueQuantityCodeServiceInterface;
use App\Modules\CentralModule\v1\UniqueQuantityCode\Models\UniqueQuantityCode;
use App\Modules\CentralModule\v1\UniqueQuantityCode\Repositories\UniqueQuantityCodeRepository;
use App\Support\Crud\BaseService;

class UniqueQuantityCodeService extends BaseService implements UniqueQuantityCodeServiceInterface
{
    public function __construct(UniqueQuantityCodeRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getById(string $id): UniqueQuantityCode
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): UniqueQuantityCode
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): UniqueQuantityCode
    {
        return $this->repository->update($id, $data);
    }
}
