<?php

namespace App\Support\Crud;

use App\Support\Crud\Contracts\CrudRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Shared Eloquent repository with a tenant-aware cache layer.
 *
 * Each module repository sets $model and may override $with, $searchableFields
 * or $filterableFields. Cache keys include the connection database/schema so
 * data from one company database never leaks into another.
 */
abstract class BaseRepository implements CrudRepositoryInterface
{
    /** @var class-string<Model> */
    protected string $model = '';

    /** @var array<int, string> */
    protected array $with = [];

    /** @var array<int, string> */
    protected array $searchableFields = [];

    /** @var array<int, string> */
    protected array $filterableFields = [];

    protected bool $cacheEnabled = true;

    protected int $cacheTtl = 300;

    protected ?string $searchQuery = null;

    /** @var array<int, string> */
    protected array $searchFields = [];

    /** @var array<string, mixed> */
    protected array $filters = [];

    /** @var array<int, array{0: string, 1: string}> */
    protected array $sorts = [];

    public function cache(bool $enabled = true): static
    {
        $this->cacheEnabled = $enabled;

        return $this;
    }

    public function with(array $relations): static
    {
        $this->with = array_values(array_unique(array_merge($this->with, $relations)));

        return $this;
    }

    public function getWith(): array
    {
        return $this->with;
    }

    public function query(): Builder
    {
        $model = $this->model;

        return $model::query()->with($this->with);
    }

    public function all(): Collection
    {
        return $this->remember('all', [$this->with], fn () => $this->query()->get());
    }

    public function find(string $id): ?Model
    {
        $model = $this->model;

        return $this->remember(
            'find',
            [$id, $this->with],
            fn () => $model::query()->with($this->with)->find($id),
        );
    }

    public function findOrFail(string $id): Model
    {
        $model = $this->model;
        $record = $this->remember(
            'findOrFail',
            [$id, $this->with],
            fn () => $model::query()->with($this->with)->find($id),
        );

        if (! $record) {
            throw (new ModelNotFoundException)->setModel($model, [$id]);
        }

        return $record;
    }

    public function findMany(array $ids, array $with = []): Collection
    {
        $relations = array_values(array_unique(array_merge($this->with, $with)));

        return $this->remember(
            'findMany',
            [$ids, $relations],
            fn () => ($this->model)::query()->with($relations)->whereIn('id', $ids)->get(),
        );
    }

    public function first(array $conditions = [], array $with = []): ?Model
    {
        $relations = array_values(array_unique(array_merge($this->with, $with)));

        return $this->remember(
            'first',
            [$conditions, $relations],
            fn () => ($this->model)::query()->with($relations)->where($conditions)->first(),
        );
    }

    public function firstWhere(string $column, mixed $value): ?Model
    {
        return $this->first([$column => $value]);
    }

    public function value(string $column, string $id): mixed
    {
        return ($this->model)::query()->whereKey($id)->value($column);
    }

    public function where(array $conditions, array $with = []): Collection
    {
        $relations = array_values(array_unique(array_merge($this->with, $with)));

        return $this->remember(
            'where',
            [$conditions, $relations],
            fn () => ($this->model)::query()->with($relations)->where($conditions)->get(),
        );
    }

    public function whereIn(string $column, array $values, array $with = []): Collection
    {
        $relations = array_values(array_unique(array_merge($this->with, $with)));

        return $this->remember(
            'whereIn',
            [$column, $values, $relations],
            fn () => ($this->model)::query()->with($relations)->whereIn($column, $values)->get(),
        );
    }

    public function latest(string $column = 'created_at', int $limit = 15, array $with = []): Collection
    {
        $relations = array_values(array_unique(array_merge($this->with, $with)));

        return $this->remember(
            'latest',
            [$column, $limit, $relations],
            fn () => ($this->model)::query()->with($relations)->orderByDesc($column)->limit($limit)->get(),
        );
    }

    public function pluck(string $column, ?string $key = null): Collection
    {
        return ($this->model)::query()->pluck($column, $key);
    }

    public function count(array $conditions = []): int
    {
        return $this->remember(
            'count',
            [$conditions],
            fn () => (int) ($this->model)::query()->where($conditions)->count(),
        );
    }

    public function exists(array $conditions = []): bool
    {
        return $this->remember(
            'exists',
            [$conditions],
            fn () => (bool) ($this->model)::query()->where($conditions)->exists(),
        );
    }

    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        $relations = array_values(array_unique(array_merge($this->with, $with)));
        $page = max(1, (int) request()->query('page', 1));

        return $this->remember(
            'paginate',
            [$perPage, $page, $relations],
            fn () => ($this->model)::query()->with($relations)->paginate($perPage),
        );
    }

    public function search(?string $search, array $fields = []): static
    {
        $this->searchQuery = $search;
        $this->searchFields = $fields !== [] ? $fields : $this->searchableFields;

        return $this;
    }

    public function filter(array $filters): static
    {
        $this->filters = $filters;

        return $this;
    }

    public function sortBy(string $column, string $direction = 'asc'): static
    {
        $this->sorts[] = [$column, strtolower($direction) === 'desc' ? 'desc' : 'asc'];

        return $this;
    }

    public function getPaginated(int $perPage = 15): LengthAwarePaginator
    {
        $state = [$this->searchQuery, $this->searchFields, $this->filters, $this->sorts];
        $page = max(1, (int) request()->query('page', 1));

        $result = $this->remember(
            'getPaginated',
            [$perPage, $page, $state, $this->with],
            fn () => $this->buildFilteredQuery()->paginate($perPage),
        );

        $this->resetQueryState();

        return $result;
    }

    public function getAllFiltered(): Collection
    {
        $state = [$this->searchQuery, $this->searchFields, $this->filters, $this->sorts];

        $result = $this->remember(
            'getAllFiltered',
            [$state, $this->with],
            fn () => $this->buildFilteredQuery()->get(),
        );

        $this->resetQueryState();

        return $result;
    }

    protected function buildFilteredQuery(): Builder
    {
        $query = $this->query();

        if ($this->searchQuery !== null && $this->searchQuery !== '' && $this->searchFields !== []) {
            $search = $this->searchQuery;
            $like = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

            $query->where(function (Builder $where) use ($search, $like) {
                foreach ($this->searchFields as $index => $field) {
                    $index === 0
                        ? $where->where($field, $like, '%'.$search.'%')
                        : $where->orWhere($field, $like, '%'.$search.'%');
                }
            });
        }

        foreach ($this->filters as $field => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            if ($this->filterableFields !== [] && ! in_array($field, $this->filterableFields, true)) {
                continue;
            }

            $query->where($field, $value);
        }

        foreach ($this->sorts as [$column, $direction]) {
            $query->orderBy($column, $direction);
        }

        return $query;
    }

    protected function resetQueryState(): void
    {
        $this->searchQuery = null;
        $this->searchFields = [];
        $this->filters = [];
        $this->sorts = [];
    }

    public function create(array $data): Model
    {
        $model = $this->model;
        $record = $model::create($data);
        $this->invalidateCache();

        return $record;
    }

    public function firstOrCreate(array $attributes, array $values = []): Model
    {
        $model = $this->model;
        $record = $model::query()->firstOrCreate($attributes, $values);

        if ($record->wasRecentlyCreated) {
            $this->invalidateCache();
        }

        return $record;
    }

    public function updateOrCreate(array $attributes, array $values = []): Model
    {
        $model = $this->model;
        $record = $model::query()->updateOrCreate($attributes, $values);
        $this->invalidateCache();

        return $record;
    }

    public function upsert(array $rows, array $uniqueBy, array $update = []): int
    {
        $affected = ($this->model)::query()->upsert($rows, $uniqueBy, $update);
        $this->invalidateCache();

        return (int) $affected;
    }

    public function update(string $id, array $data): Model
    {
        $model = $this->model;
        $record = $model::query()->findOrFail($id);
        $record->update($data);
        $this->invalidateCache();

        return $record->fresh();
    }

    public function updateWhere(array $conditions, array $data): int
    {
        $affected = ($this->model)::query()->where($conditions)->update($data);
        $this->invalidateCache();

        return (int) $affected;
    }

    public function delete(string $id): bool
    {
        $model = $this->model;
        $record = $model::query()->findOrFail($id);
        $deleted = (bool) $record->delete();
        $this->invalidateCache();

        return $deleted;
    }

    public function deleteMany(array $ids): int
    {
        $deleted = (int) ($this->model)::query()->whereIn('id', $ids)->delete();
        $this->invalidateCache();

        return $deleted;
    }

    public function deleteWhere(array $conditions): int
    {
        $deleted = (int) ($this->model)::query()->where($conditions)->delete();
        $this->invalidateCache();

        return $deleted;
    }

    protected function remember(string $operation, array $parameters, \Closure $callback): mixed
    {
        if (! $this->cacheEnabled) {
            return $callback();
        }

        return Cache::remember(
            $this->cacheKey($operation, $parameters),
            now()->addSeconds($this->cacheTtl),
            $callback,
        );
    }

    protected function cacheKey(string $operation, array $parameters): string
    {
        $model = new $this->model;
        $connection = $model->getConnectionName();
        $database = (string) config("database.connections.{$connection}.database", '');
        $schema = (string) config("database.connections.{$connection}.search_path", 'public');
        $scope = md5($connection.'|'.$database.'|'.$schema.'|'.$model->getTable());
        $version = (string) Cache::get($this->cacheVersionKey(), '1');

        return 'erp:repo:'.$scope.':'.$version.':'.$operation.':'.md5(json_encode($parameters));
    }

    protected function cacheVersionKey(): string
    {
        $model = new $this->model;
        $connection = $model->getConnectionName();
        $database = (string) config("database.connections.{$connection}.database", '');
        $schema = (string) config("database.connections.{$connection}.search_path", 'public');

        return 'erp:repo:version:'.md5($connection.'|'.$database.'|'.$schema.'|'.$model->getTable());
    }

    protected function invalidateCache(): void
    {
        Cache::forever($this->cacheVersionKey(), (string) Str::ulid());
    }
}
