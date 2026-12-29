<?php

namespace App\Modules\CentralModule\v1\Country\Services;

use App\Modules\CentralModule\v1\Country\Contracts\CountryServiceInterface;
use App\Modules\CentralModule\v1\Country\Models\Country;
use App\Modules\CentralModule\v1\Country\Repositories\CountryRepository;
use App\Support\Crud\BaseService;

class CountryService extends BaseService implements CountryServiceInterface
{
    public function __construct(CountryRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getById(string $id): Country
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Country
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Country
    {
        return $this->repository->update($id, $data);
    }
}
