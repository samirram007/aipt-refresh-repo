<?php

namespace App\Modules\TransactionModules\v1\VoucherPaymentMode\Services;

use App\Modules\TransactionModules\v1\VoucherPaymentMode\Contracts\VoucherPaymentModeServiceInterface;
use App\Modules\TransactionModules\v1\VoucherPaymentMode\Models\VoucherPaymentMode;
use App\Modules\TransactionModules\v1\VoucherPaymentMode\Repositories\VoucherPaymentModeRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class VoucherPaymentModeService extends BaseService implements VoucherPaymentModeServiceInterface
{
    public function __construct(VoucherPaymentModeRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?VoucherPaymentMode
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): VoucherPaymentMode
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): VoucherPaymentMode
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
