<?php

namespace App\Support\Crud;

use App\Support\Crud\Contracts\BaseServiceInterface;
use App\Support\Crud\Contracts\CrudRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * Shared service for simple CRUD modules. Module services extend this class
 * and add their typed methods or domain logic.
 */
abstract class BaseService implements BaseServiceInterface
{
    public function __construct(protected CrudRepositoryInterface $repository) {}

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): mixed
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): mixed
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): mixed
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
