<?php

namespace App\Modules\TenantModules\v1\TestItem\Services;

use App\Modules\TenantModules\v1\TestItem\Contracts\TestItemServiceInterface;
use App\Modules\TenantModules\v1\TestItem\Models\TestItem;
use Illuminate\Database\Eloquent\Collection;

class TestItemService implements TestItemServiceInterface
{
    protected $resource = [];

    public function getAll(): Collection
    {
        return TestItem::with($this->resource)->get();
    }

    public function getById(string $id): ?TestItem
    {
        return TestItem::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): TestItem
    {
        return TestItem::create($data);
    }

    public function update(array $data, string $id): TestItem
    {
        $record = TestItem::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = TestItem::findOrFail($id);

        return $record->delete();
    }
}
