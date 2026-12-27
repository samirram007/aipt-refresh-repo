<?php

namespace App\Modules\BaseModules\v1\Post\Services;

use App\Modules\BaseModules\v1\Post\Contracts\PostServiceInterface;
use App\Modules\BaseModules\v1\Post\Models\Post;
use Illuminate\Database\Eloquent\Collection;

class PostService implements PostServiceInterface
{
    public function getAll(): Collection
    {
        return Post::all();
    }

    public function getById(string $id): Post
    {
        return Post::findOrFail($id);
    }

    public function store(array $data): Post
    {
        return Post::create($data);
    }

    public function update(array $data, string $id): Post
    {
        $record = Post::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Post::findOrFail($id);

        return $record->delete();
    }
}
