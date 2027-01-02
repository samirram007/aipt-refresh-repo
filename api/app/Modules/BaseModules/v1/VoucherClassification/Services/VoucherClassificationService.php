<?php

namespace App\Modules\BaseModules\v1\VoucherClassification\Services;

use App\Modules\BaseModules\v1\VoucherClassification\Contracts\VoucherClassificationServiceInterface;
use App\Modules\BaseModules\v1\VoucherClassification\Models\VoucherClassification;
use App\Modules\BaseModules\v1\VoucherClassification\Repositories\VoucherClassificationRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class VoucherClassificationService extends BaseService implements VoucherClassificationServiceInterface
{
    public function __construct(VoucherClassificationRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?VoucherClassification
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): VoucherClassification
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): VoucherClassification
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
