<?php

namespace App\Modules\CentralModule\v1\CompanyType\Services;

use App\Modules\CentralModule\v1\CompanyType\Contracts\CompanyTypeServiceInterface;
use App\Modules\CentralModule\v1\CompanyType\Models\CompanyType;
use App\Modules\CentralModule\v1\CompanyType\Repositories\CompanyTypeRepository;
use App\Support\Crud\BaseService;

class CompanyTypeService extends BaseService implements CompanyTypeServiceInterface
{
    public function __construct(CompanyTypeRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getById(string $id): CompanyType
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): CompanyType
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): CompanyType
    {
        return $this->repository->update($id, $data);
    }
}
