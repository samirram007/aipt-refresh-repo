<?php

namespace App\Modules\BaseModules\v1\Transporter\Services;

use App\Modules\BaseModules\v1\Transporter\Contracts\TransporterServiceInterface;
use App\Modules\BaseModules\v1\Transporter\Models\Transporter;
use App\Modules\BaseModules\v1\Transporter\Repositories\TransporterRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class TransporterService extends BaseService implements TransporterServiceInterface
{
    public function __construct(TransporterRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?Transporter
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Transporter
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Transporter
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
