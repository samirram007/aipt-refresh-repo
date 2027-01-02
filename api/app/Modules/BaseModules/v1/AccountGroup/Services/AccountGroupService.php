<?php

namespace App\Modules\BaseModules\v1\AccountGroup\Services;

use App\Modules\BaseModules\v1\AccountGroup\Contracts\AccountGroupServiceInterface;
use App\Modules\BaseModules\v1\AccountGroup\Models\AccountGroup;
use App\Modules\BaseModules\v1\AccountGroup\Repositories\AccountGroupRepository;
use Illuminate\Database\Eloquent\Collection;

class AccountGroupService implements AccountGroupServiceInterface
{
    public function __construct(protected AccountGroupRepository $repository) {}

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?AccountGroup
    {
        /** @var AccountGroup $record */
        $record = $this->repository->findOrFail($id);

        return $record;
    }

    public function store(array $data): AccountGroup
    {
        /** @var AccountGroup $record */
        $record = $this->repository->create($data);

        return $record->load($this->repository->getWith());
    }

    public function update(array $data, string $id): AccountGroup
    {
        /** @var AccountGroup $record */
        $record = $this->repository->update($id, $data);

        return $record->load($this->repository->getWith());
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getCurrentLiabilityGroups(): Collection
    {
        return $this->repository->getCurrentLiabilityGroups();
    }
}
