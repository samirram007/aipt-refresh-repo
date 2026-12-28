<?php

namespace App\Modules\BaseModules\v1\StockItemPrice\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StockItemPriceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'stock_item_id' => ['required', 'uuid', 'exists:stock_items,id'],
            'pricing_method' => ['required', 'in:mrp,list,cost_plus,discount,contract,dynamic'],
            'price' => ['required', 'numeric', 'min:0'],
            'markup_percent' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'discount_percent' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'currency' => ['sometimes', 'string', 'max:10'],
            'customer_id' => ['sometimes', 'nullable', 'uuid', 'exists:customers,id'],
            'customer_group_id' => ['sometimes', 'nullable', 'uuid'],
            'region_id' => ['sometimes', 'nullable', 'uuid'],
            'channel' => ['sometimes', 'nullable', 'in:retail,wholesale,online,export'],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['sometimes', 'nullable', 'date', 'after_or_equal:effective_from'],
        ];

        // For update requests, make validation more flexible
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['stock_item_id'] = ['sometimes', 'required', 'uuid', 'exists:stock_items,id'];
            $rules['pricing_method'] = ['sometimes', 'required', 'in:mrp,list,cost_plus,discount,contract,dynamic'];
            $rules['price'] = ['sometimes', 'required', 'numeric', 'min:0'];
            $rules['markup_percent'] = ['sometimes', 'nullable', 'numeric', 'min:0'];
            $rules['discount_percent'] = ['sometimes', 'nullable', 'numeric', 'min:0'];
            $rules['currency'] = ['sometimes', 'string', 'max:10'];
            $rules['customer_id'] = ['sometimes', 'nullable', 'uuid', 'exists:customers,id'];
            $rules['customer_group_id'] = ['sometimes', 'nullable', 'uuid'];
            $rules['region_id'] = ['sometimes', 'nullable', 'uuid'];
            $rules['channel'] = ['sometimes', 'nullable', 'in:retail,wholesale,online,export'];
            $rules['effective_from'] = ['sometimes', 'required', 'date'];
            $rules['effective_to'] = ['sometimes', 'nullable', 'date', 'after_or_equal:effective_from'];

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
