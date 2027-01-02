<?php

namespace App\Modules\BaseModules\v1\VoucherType\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\VoucherCategory\Resources\VoucherCategoryResource;
use Illuminate\Http\Request;

class VoucherTypeResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        $classificationGroup = $this->whenLoaded('classificationGroup');

        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'printName' => $this->print_name,
            'alias' => $this->alias,
            'description' => $this->description,
            'moduleLink' => $this->module_link,
            'status' => $this->status,
            'icon' => $this->icon,
            'voucherCategoryId' => $this->voucher_category_id,
            'voucherCategory' => new VoucherCategoryResource($this->whenLoaded('voucher_category')),
            'classificationGroupId' => $this->classification_group_id,
            'classificationGroupName' => $this->relationLoaded('classificationGroup')
                ? $this->classificationGroup?->name
                : null,
            'classificationGroup' => $classificationGroup
                ? [
                    'id' => $this->classificationGroup?->id,
                    'code' => $this->classificationGroup?->code,
                    'name' => $this->classificationGroup?->name,
                    'icon' => $this->classificationGroup?->icon,
                    'status' => $this->classificationGroup?->status,
                ]
                : null,
            'capabilities' => $this->capabilities ?? [],
            'settings' => $this->settings ?? [],
            'origin' => $this->origin,
            'defaultClassId' => $this->default_class_id,
            'parentId' => $this->parent_id,
            'parentTypeId' => $this->parent_type_id,
            'categoryId' => $this->category_id,
            'baseVoucherTypeId' => $this->base_voucher_type_id,
            'companyId' => $this->company_id,
            'numberingMode' => $this->numbering_mode,
            'numberingMethod' => $this->numbering_method,
            'voucherNumberPeriod' => $this->voucher_number_period,
            'defaultVoucherNumberPrefix' => $this->default_voucher_number_prefix,
            'defaultVoucherNumberLength' => $this->default_voucher_number_length,
            'requiresApproval' => (bool) $this->requires_approval,
            'printAfterSave' => (bool) $this->print_after_save,
            'isSystemDefault' => (bool) $this->is_system_default,
            'isFinancial' => (bool) $this->is_financial,
            'isEffecting' => (bool) $this->is_effecting,
            'isHidden' => (bool) $this->is_hidden,
            'isSystem' => (bool) $this->is_system,
            'isActive' => (bool) ($this->is_active ?? true),
        ];
    }
}
