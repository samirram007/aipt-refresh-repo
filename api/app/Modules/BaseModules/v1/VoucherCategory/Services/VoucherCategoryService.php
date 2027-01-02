<?php

namespace App\Modules\BaseModules\v1\VoucherCategory\Services;

use App\Modules\BaseModules\v1\VoucherCategory\Contracts\VoucherCategoryServiceInterface;
use App\Modules\BaseModules\v1\VoucherCategory\Models\VoucherCategory;
use App\Modules\BaseModules\v1\VoucherCategory\Repositories\VoucherCategoryRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class VoucherCategoryService extends BaseService implements VoucherCategoryServiceInterface
{
    public function __construct(VoucherCategoryRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?VoucherCategory
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): VoucherCategory
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): VoucherCategory
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
