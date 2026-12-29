<?php

namespace App\Modules\CentralModule\v1\GstRegistrationType\Services;

use App\Modules\CentralModule\v1\GstRegistrationType\Contracts\GstRegistrationTypeServiceInterface;
use App\Modules\CentralModule\v1\GstRegistrationType\Models\GstRegistrationType;
use App\Modules\CentralModule\v1\GstRegistrationType\Repositories\GstRegistrationTypeRepository;
use App\Support\Crud\BaseService;

class GstRegistrationTypeService extends BaseService implements GstRegistrationTypeServiceInterface
{
    public function __construct(GstRegistrationTypeRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getById(string $id): GstRegistrationType
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): GstRegistrationType
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): GstRegistrationType
    {
        return $this->repository->update($id, $data);
    }
}
