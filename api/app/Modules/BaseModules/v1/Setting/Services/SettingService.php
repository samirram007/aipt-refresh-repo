<?php

namespace App\Modules\BaseModules\v1\Setting\Services;

use App\Modules\BaseModules\v1\Setting\Contracts\SettingServiceInterface;
use App\Modules\BaseModules\v1\Setting\Models\Setting;
use App\Modules\BaseModules\v1\Setting\Repositories\SettingRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class SettingService extends BaseService implements SettingServiceInterface
{
    public function __construct(SettingRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): Setting
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Setting
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Setting
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
