<?php

namespace App\Modules\BaseModules\v1\AccountLedger\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccountLedgerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['sometimes', 'required', 'string', 'max:255', 'unique:account_ledgers,code'],
            'account_group_id' => ['sometimes', 'nullable', 'uuid', 'exists:account_groups,id'],
            'description' => ['sometimes'],
            'status' => ['sometimes'],
            'icon' => ['sometimes'],
            'ledgerable_id' => ['sometimes', 'nullable', 'uuid'],
            'ledgerable_type' => ['sometimes', 'nullable', 'string'],
        ];

        // For update requests, make validation more flexible
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['name'] = ['sometimes', 'required', 'string', 'max:255'];
            $rules['code'] = ['sometimes', 'required', 'string', 'max:255', 'unique:account_ledgers,code,'.$this->route('account_ledger')];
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
