<?php

namespace App\Modules\BaseModules\v1\Post\Services;

use App\Modules\BaseModules\v1\Post\Contracts\PostServiceInterface;
use App\Modules\BaseModules\v1\Post\Models\Post;
use App\Modules\BaseModules\v1\Post\Repositories\PostRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class PostService extends BaseService implements PostServiceInterface
{
    public function __construct(PostRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): Post
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): Post
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): Post
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }
}
