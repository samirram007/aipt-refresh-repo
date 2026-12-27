<?php

namespace App\Modules\CentralModule\v1\Language\Services;

use App\Modules\CentralModule\v1\Language\Contracts\LanguageServiceInterface;
use App\Modules\CentralModule\v1\Language\Models\Language;
use Illuminate\Database\Eloquent\Collection;

class LanguageService implements LanguageServiceInterface
{
    public function getAll(): Collection
    {
        return Language::all();
    }

    public function getById(string $id): Language
    {
        return Language::findOrFail($id);
    }

    public function store(array $data): Language
    {
        return Language::create($data);
    }

    public function update(array $data, string $id): Language
    {
        $record = Language::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Language::findOrFail($id);

        return $record->delete();
    }
}
