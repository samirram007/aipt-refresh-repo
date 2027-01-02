<?php

namespace App\Modules\TransactionModules\v1\VoucherDispatchDetail\Services;

use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Contracts\VoucherDispatchDetailServiceInterface;
use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Models\VoucherDispatchDetail;
use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Repositories\VoucherDispatchDetailRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class VoucherDispatchDetailService extends BaseService implements VoucherDispatchDetailServiceInterface
{
    public function __construct(VoucherDispatchDetailRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?VoucherDispatchDetail
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): VoucherDispatchDetail
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): VoucherDispatchDetail
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
