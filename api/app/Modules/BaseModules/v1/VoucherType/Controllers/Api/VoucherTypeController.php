<?php

namespace App\Modules\BaseModules\v1\VoucherType\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\VoucherType\Facades\VoucherNumberFacade;
use App\Modules\BaseModules\v1\VoucherType\Facades\VoucherTypeFacade;
use App\Modules\BaseModules\v1\VoucherType\Requests\VoucherTypeRequest;
use App\Modules\BaseModules\v1\VoucherType\Resources\VoucherTypeCollection;
use App\Modules\BaseModules\v1\VoucherType\Resources\VoucherTypeResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\DB;

class VoucherTypeController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = VoucherTypeFacade::getAll();

        return new VoucherTypeCollection($data);
    }

    public function show(string $id): ?SuccessResource
    {
        $data = VoucherTypeFacade::getById($id);

        return new VoucherTypeResource($data, $message = 'VoucherType retrieved successfully');

    }

    public function store(VoucherTypeRequest $request): SuccessResource
    {
        $data = VoucherTypeFacade::store($request->validated());

        return new VoucherTypeResource($data, $message = 'VoucherType created successfully');

    }

    public function update(VoucherTypeRequest $request, string $id): SuccessResource
    {
        $data = VoucherTypeFacade::update($request->validated(), $id);

        return new VoucherTypeResource($data, $message = 'VoucherType updated successfully');

    }

    public function destroy(string $id): SuccessResource
    {
        $result = VoucherTypeFacade::delete($id);

        return new SuccessResource(null, $result ? 'VoucherType deleted successfully' : 'VoucherType not found', $result ? 200 : 404);
    }

    public function config(string $id): SuccessResource
    {
        $db = DB::connection('company');
        $type = $db->table('voucher_types')->where('id', $id)->first();

        if (! $type) {
            abort(404, 'Voucher type not found');
        }

        $category = null;
        $categoryId = $type->category_id ?? $type->voucher_category_id ?? null;
        if ($categoryId) {
            $category = $db->table('voucher_categories')->where('id', $categoryId)->first();
        }

        $classificationGroup = null;
        if (! empty($type->classification_group_id)) {
            $classificationGroup = $db->table('voucher_classification_groups')
                ->where('id', $type->classification_group_id)
                ->first();
        }

        $typeIds = array_values(array_filter([$id, $type->parent_type_id ?? $type->parent_id ?? null]));
        $classifications = $db->table('voucher_classifications')
            ->whereIn('voucher_type_id', $typeIds)
            ->get();

        $enriched = $classifications->map(function ($classification) use ($db) {
            $classification->filters = $db->table('voucher_classification_filters')
                ->where('voucher_classification_id', $classification->id)->get();
            $classification->allocations = $db->table('voucher_classification_allocations')
                ->where('voucher_classification_id', $classification->id)->get();
            $classification->tax_rules = $db->table('voucher_classification_tax_rules')
                ->where('voucher_classification_id', $classification->id)->get();
            $classification->inventory_maps = $db->table('voucher_classification_inventory_maps')
                ->where('voucher_classification_id', $classification->id)->get();
            $classification->ui_configs = $db->table('voucher_classification_ui_configs')
                ->where('voucher_classification_id', $classification->id)->get();

            return $classification;
        })->values()->all();

        $classes = $db->table('voucher_classes')
            ->where('voucher_type_id', $id)
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        $defaultClass = null;
        if (! empty($type->default_class_id)) {
            $defaultClass = $db->table('voucher_classes')
                ->where('id', $type->default_class_id)
                ->first();
        }

        $preview = '';
        try {
            $preview = VoucherNumberFacade::previewNextNumber([
                'voucher_type_id' => $id,
                'voucher_date' => now()->toDateString(),
            ]);
        } catch (\Throwable $e) {
            $preview = '';
        }

        return new SuccessResource([
            'voucherType' => $type,
            'category' => $category,
            'classificationGroup' => $classificationGroup,
            'defaultClass' => $defaultClass,
            'voucherClasses' => $classes,
            'availableClassifications' => $enriched,
            'nextVoucherNoPreview' => $preview,
        ], 'VoucherType configuration retrieved successfully');
    }
}
