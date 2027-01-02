<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Repositories;

use App\Modules\BaseModules\v1\VoucherConfig\Contracts\VoucherConfigRepositoryInterface;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClass;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClassificationGroup;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClassVersion;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherNumberAllocation;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherNumberingPolicy;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherNumberingSeries;
use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use App\Support\Crud\BaseRepository;

class VoucherConfigRepository extends BaseRepository implements VoucherConfigRepositoryInterface
{
    protected string $model = VoucherClass::class;

    public function classificationGroups()
    {
        return VoucherClassificationGroup::query()->orderBy('name')->get();
    }

    public function voucherTypes()
    {
        return VoucherType::query()->orderBy('name')->get();
    }

    public function findVoucherType(string $id): VoucherType
    {
        return VoucherType::query()->findOrFail($id);
    }

    public function findVoucherClass(string $id): VoucherClass
    {
        return VoucherClass::query()->findOrFail($id);
    }

    public function findClassVersion(string $id): VoucherClassVersion
    {
        return VoucherClassVersion::query()->findOrFail($id);
    }

    public function classesForType(string $typeId)
    {
        return VoucherClass::query()
            ->where('voucher_type_id', $typeId)
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();
    }

    public function allClasses(?string $typeId = null)
    {
        return VoucherClass::query()
            ->when($typeId, fn ($query, $id) => $query->where('voucher_type_id', $id))
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();
    }

    public function numberingPolicy(string $classId)
    {
        return VoucherNumberingPolicy::query()->where('voucher_class_id', $classId)->first();
    }

    public function numberingSeries(string $classId)
    {
        return VoucherNumberingSeries::query()
            ->where('voucher_class_id', $classId)
            ->orderBy('priority')
            ->get();
    }

    public function findSeries(string $seriesId): VoucherNumberingSeries
    {
        return VoucherNumberingSeries::query()->findOrFail($seriesId);
    }

    public function allocations(string $seriesId)
    {
        return VoucherNumberAllocation::query()
            ->where('series_id', $seriesId)
            ->orderByDesc('allocated_at')
            ->limit(100)
            ->get();
    }
}
