<?php

namespace App\Modules\BaseModules\v1\AccountGroup\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccountGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255', 'unique:account_groups'],
            'code' => ['sometimes'],
            'parent_id' => ['sometimes', 'nullable', 'uuid', 'exists:account_groups,id'],
            'account_nature_id' => ['sometimes', 'nullable', 'uuid', 'exists:account_natures,id'],
            'description' => ['sometimes'],
            'status' => ['sometimes'],
            'icon' => ['sometimes'],
            'is_primary' => ['sometimes', 'boolean'],
            'is_system' => ['sometimes', 'boolean'],
            'is_hidden' => ['sometimes', 'boolean'],
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['name'] = ['sometimes', 'required', 'string', 'max:255', 'unique:account_groups,name,'.$this->route('account_group')];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
        ];
    }
}
