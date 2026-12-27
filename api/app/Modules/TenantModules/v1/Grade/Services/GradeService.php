<?php

namespace App\Modules\TenantModules\v1\Grade\Services;

use App\Modules\TenantModules\v1\Grade\Contracts\GradeServiceInterface;
use App\Modules\TenantModules\v1\Grade\Models\Grade;
use Illuminate\Database\Eloquent\Collection;

class GradeService implements GradeServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return Grade::with($this->resource)->get();
    }

    public function getById(string $id): ?Grade
    {
        return Grade::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): Grade
    {
        return Grade::create($data);
    }

    public function update(array $data, string $id): Grade
    {
        $record = Grade::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = Grade::findOrFail($id);

        return $record->delete();
    }
}
