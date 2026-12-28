<?php

namespace App\Modules\BaseModules\v1\StockItemBatch\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockItemBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'stock_item_id' => ['required', 'uuid', 'exists:stock_items,id'],
            'batch_no' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'storage_unit_id' => ['required', 'uuid', 'exists:storage_units,id'],
            'manufacture_date' => ['required', 'date'],
            'expiry_date' => ['sometimes', 'nullable', 'date', 'after_or_equal:manufacture_date'],
            'status' => ['sometimes', 'required', 'string', 'max:255'],
        ];

        // For update requests, make validation more flexible
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['stock_item_id'] = ['sometimes', 'required', 'uuid', 'exists:stock_items,id'];
            $rules['batch_no'] = ['sometimes', 'required', 'string', 'max:255'];
            $rules['quantity'] = ['sometimes', 'required', 'numeric', 'min:0'];
            $rules['storage_unit_id'] = ['sometimes', 'required', 'uuid', 'exists:storage_units,id'];
            $rules['manufacture_date'] = ['sometimes', 'required', 'date'];
            $rules['expiry_date'] = ['sometimes', 'nullable', 'date', 'after_or_equal:manufacture_date'];

        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'name.unique' => 'The name has already been taken.',
            'code.required' => 'The code field is required.',
            'code.string' => 'The code must be a string.',
            'code.max' => 'The code may not be greater than 255 characters.',
            'code.unique' => 'The code has already been taken.',
            'description.required   ' => 'The description field is required.',
            'description.string' => 'The description must be a string.',
            'description.max' => 'The description may not be greater than 255 characters.',
            'status.required' => 'The status field is required.',
            'status.string' => 'The status must be a string.',
        ];
    }
}
