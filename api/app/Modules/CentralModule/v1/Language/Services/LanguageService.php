<?php

namespace App\Modules\CentralModule\v1\Language\Services;

use App\Modules\CentralModule\v1\Language\Contracts\LanguageServiceInterface;
use App\Modules\CentralModule\v1\Language\Models\Language;
use App\Modules\CentralModule\v1\Language\Repositories\LanguageRepository;
use App\Support\Crud\BaseService;

class LanguageService extends BaseService implements LanguageServiceInterface
{
    public function __construct(LanguageRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getById(string $id): Language
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Language
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Language
    {
        return $this->repository->update($id, $data);
    }
}
