<?php

namespace App\Modules\BaseModules\v1\Post\Repositories;

use App\Modules\BaseModules\v1\Post\Contracts\PostRepositoryInterface;
use App\Modules\BaseModules\v1\Post\Models\Post;
use App\Support\Crud\BaseRepository;

class PostRepository extends BaseRepository implements PostRepositoryInterface
{
    protected string $model = Post::class;

    protected array $with = [];
}
