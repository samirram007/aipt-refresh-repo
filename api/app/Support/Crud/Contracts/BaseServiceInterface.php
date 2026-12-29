<?php

namespace App\Support\Crud\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface BaseServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): mixed;

    public function store(array $data): mixed;

    public function update(array $data, string $id): mixed;

    public function delete(string $id): bool;
}
