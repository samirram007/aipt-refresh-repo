<?php

namespace App\Modules\CentralModule\v1\Currency\Services;

use App\Modules\CentralModule\v1\Currency\Contracts\CurrencyServiceInterface;
use App\Modules\CentralModule\v1\Currency\Models\Currency;
use App\Modules\CentralModule\v1\Currency\Repositories\CurrencyRepository;
use App\Support\Crud\BaseService;

class CurrencyService extends BaseService implements CurrencyServiceInterface
{
    public function __construct(CurrencyRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getById(string $id): Currency
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Currency
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Currency
    {
        return $this->repository->update($id, $data);
    }
}
