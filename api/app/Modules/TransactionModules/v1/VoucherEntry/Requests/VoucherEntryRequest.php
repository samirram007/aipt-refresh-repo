<?php

namespace App\Modules\TransactionModules\v1\VoucherEntry\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class VoucherEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        $rules = [
            'voucher_id' => ['required', 'uuid', 'exists:vouchers,id'],
            'entry_order' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'account_ledger_id' => ['required', 'uuid', 'exists:account_ledgers,id'],
            'debit' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'credit' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'remarks' => ['sometimes', 'nullable', 'string', 'max:255'],
            'id' => ['sometimes', 'nullable', 'uuid', 'exists:voucher_entries,id'],
            'is_deleted' => ['sometimes', 'boolean'],
        ];

        if ($isUpdate) {
            $rules['voucher_id'] = ['sometimes', 'required', 'uuid', 'exists:vouchers,id'];
            $rules['account_ledger_id'] = ['sometimes', 'required', 'uuid', 'exists:account_ledgers,id'];
        }

        return $rules;
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                if ($this->boolean('is_deleted')) {
                    return;
                }

                $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
                if ($isUpdate && ! $this->has('debit') && ! $this->has('credit')) {
                    return;
                }

                $debit = (float) ($this->input('debit') ?? 0);
                $credit = (float) ($this->input('credit') ?? 0);

                if ($debit < 0 || $credit < 0) {
                    $validator->errors()->add('debit', 'Debit and credit amounts cannot be negative.');
                } elseif ($debit <= 0 && $credit <= 0) {
                    $validator->errors()->add('debit', 'Enter either a debit or a credit amount greater than zero.');
                } elseif ($debit > 0 && $credit > 0) {
                    $validator->errors()->add('debit', 'An entry line can have a debit or a credit amount, not both.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'voucher_id.required' => 'The voucher field is required.',
            'account_ledger_id.required' => 'The account ledger field is required.',
        ];
    }
}
