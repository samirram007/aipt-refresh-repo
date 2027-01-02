<?php

namespace App\Modules\TransactionModules\v1\VoucherParty\Services;

use App\Modules\TransactionModules\v1\VoucherParty\Contracts\VoucherPartyServiceInterface;
use App\Modules\TransactionModules\v1\VoucherParty\Models\VoucherParty;
use App\Modules\TransactionModules\v1\VoucherParty\Repositories\VoucherPartyRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class VoucherPartyService extends BaseService implements VoucherPartyServiceInterface
{
    public function __construct(VoucherPartyRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?VoucherParty
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): VoucherParty
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): VoucherParty
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
