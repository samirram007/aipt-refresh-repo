<?php

namespace App\Support\Crud;

use App\Support\Crud\Contracts\CrudRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Shared Eloquent repository. Each module creates one small subclass that
 * sets $model and, when needed, $with.
 */
abstract class BaseRepository implements CrudRepositoryInterface
{
    /** @var class-string<Model> */
    protected string $model = '';

    /** @var array<int, string> */
    protected array $with = [];

    protected function query(): Builder
    {
        $model = $this->model;

        return $model::query()->with($this->with);
    }

    public function all(): Collection
    {
        return $this->query()->get();
    }

    public function find(string $id): ?Model
    {
        return $this->query()->find($id);
    }

    public function findOrFail(string $id): Model
    {
        return $this->query()->findOrFail($id);
    }

    public function create(array $data): Model
    {
        $model = $this->model;

        return $model::create($data);
    }

    public function update(string $id, array $data): Model
    {
        $model = $this->model;
        $record = $model::query()->findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $model = $this->model;
        $record = $model::query()->findOrFail($id);

        return (bool) $record->delete();
    }
}
