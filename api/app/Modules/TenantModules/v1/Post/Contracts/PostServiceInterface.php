<?php

namespace App\Modules\TenantModules\v1\Post\Contracts;

use App\Modules\TenantModules\v1\Post\Models\Post;
use Illuminate\Database\Eloquent\Collection;

interface PostServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): Post;

    public function store(array $data): Post;

    public function update(array $data, string $id): Post;

    public function delete(string $id): bool;
}
