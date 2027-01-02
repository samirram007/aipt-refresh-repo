<?php

namespace App\Support\Crud\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface CrudRepositoryInterface
{
    public function cache(bool $enabled = true): static;

    public function with(array $relations): static;

    public function getWith(): array;

    public function query(): Builder;

    public function all(): Collection;

    public function find(string $id): ?Model;

    public function findOrFail(string $id): Model;

    public function findMany(array $ids, array $with = []): Collection;

    public function first(array $conditions = [], array $with = []): ?Model;

    public function firstWhere(string $column, mixed $value): ?Model;

    public function value(string $column, string $id): mixed;

    public function where(array $conditions, array $with = []): Collection;

    public function whereIn(string $column, array $values, array $with = []): Collection;

    public function latest(string $column = 'created_at', int $limit = 15, array $with = []): Collection;

    public function pluck(string $column, ?string $key = null): Collection;

    public function count(array $conditions = []): int;

    public function exists(array $conditions = []): bool;

    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator;

    public function search(?string $search, array $fields = []): static;

    public function filter(array $filters): static;

    public function sortBy(string $column, string $direction = 'asc'): static;

    public function getPaginated(int $perPage = 15): LengthAwarePaginator;

    public function getAllFiltered(): Collection;

    public function create(array $data): Model;

    public function firstOrCreate(array $attributes, array $values = []): Model;

    public function updateOrCreate(array $attributes, array $values = []): Model;

    public function upsert(array $rows, array $uniqueBy, array $update = []): int;

    public function update(string $id, array $data): Model;

    public function updateWhere(array $conditions, array $data): int;

    public function delete(string $id): bool;

    public function deleteMany(array $ids): int;

    public function deleteWhere(array $conditions): int;
}
