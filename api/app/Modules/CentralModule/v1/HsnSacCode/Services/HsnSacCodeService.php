<?php

namespace App\Modules\CentralModule\v1\HsnSacCode\Services;

use App\Modules\CentralModule\v1\HsnSacCode\Contracts\HsnSacCodeServiceInterface;
use App\Modules\CentralModule\v1\HsnSacCode\Models\HsnSacCode;
use App\Modules\CentralModule\v1\HsnSacCode\Repositories\HsnSacCodeRepository;
use App\Support\Crud\BaseService;

class HsnSacCodeService extends BaseService implements HsnSacCodeServiceInterface
{
    public function __construct(HsnSacCodeRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getById(string $id): HsnSacCode
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): HsnSacCode
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): HsnSacCode
    {
        return $this->repository->update($id, $data);
    }
}
