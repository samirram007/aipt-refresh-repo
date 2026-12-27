<?php

namespace App\Modules\CentralModule\v1\Language\Contracts;

use App\Modules\CentralModule\v1\Language\Models\Language;
use Illuminate\Database\Eloquent\Collection;

interface LanguageServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): Language;

    public function store(array $data): Language;

    public function update(array $data, string $id): Language;

    public function delete(string $id): bool;
}
