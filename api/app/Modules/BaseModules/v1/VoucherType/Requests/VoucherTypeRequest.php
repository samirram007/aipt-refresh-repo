<?php

namespace App\Modules\BaseModules\v1\VoucherType\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoucherTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $id = $this->route('voucher_type');

        $rules = [
            'name' => ['required', 'string', 'max:255', 'unique:voucher_types,name'],
            'code' => ['sometimes', 'nullable', 'string', 'max:100', 'unique:voucher_types,code'],
            'print_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'alias' => ['sometimes', 'nullable', 'string', 'max:100'],
            'description' => ['sometimes', 'nullable', 'string'],
            'status' => ['sometimes', 'string', 'max:30'],
            'icon' => ['sometimes', 'nullable', 'string', 'max:255'],
            'voucher_category_id' => ['required', 'uuid', 'exists:voucher_categories,id'],
            'parent_id' => ['sometimes', 'nullable', 'uuid', 'exists:voucher_types,id'],
            'parent_type_id' => ['sometimes', 'nullable', 'uuid', 'exists:voucher_types,id'],
            'base_voucher_type_id' => ['sometimes', 'nullable', 'uuid', 'exists:voucher_types,id'],
            'classification_group_id' => ['sometimes', 'nullable', 'uuid', 'exists:voucher_classification_groups,id'],
            'company_id' => ['sometimes', 'nullable', 'uuid'],
            'origin' => ['sometimes', 'in:system,company'],
            'default_class_id' => ['sometimes', 'nullable', 'uuid', 'exists:voucher_classes,id'],
            'capabilities' => ['sometimes', 'nullable'],
            'settings' => ['sometimes', 'nullable'],
            'is_financial' => ['sometimes', 'boolean'],
            'is_effecting' => ['sometimes', 'boolean'],
            'is_hidden' => ['sometimes', 'boolean'],
            'is_system' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'numbering_mode' => ['sometimes', 'nullable', 'string', 'max:30'],
            'numbering_method' => ['sometimes', 'nullable', 'in:AUTOMATIC,MANUAL'],
            'print_after_save' => ['sometimes', 'boolean'],
            'is_system_default' => ['sometimes', 'boolean'],
            'requires_approval' => ['sometimes', 'boolean'],
            'voucher_number_period' => ['sometimes', 'nullable', 'in:continuously,daily,weekly,monthly,quarterly,half-yearly,yearly'],
            'default_voucher_number_prefix' => ['sometimes', 'nullable', 'string', 'max:30'],
            'default_voucher_number_length' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:10'],
        ];

        // For update requests, make validation more flexible
        if ($isUpdate) {
            $rules['name'] = ['sometimes', 'required', 'string', 'max:255', 'unique:voucher_types,name,'.$id];
            $rules['code'] = ['sometimes', 'nullable', 'string', 'max:100', 'unique:voucher_types,code,'.$id];
            $rules['voucher_category_id'] = ['sometimes', 'required', 'uuid', 'exists:voucher_categories,id'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'voucher_category_id.required' => 'The voucher category field is required.',
        ];
    }
}
