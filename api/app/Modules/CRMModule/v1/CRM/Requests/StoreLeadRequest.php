<?php

namespace App\Modules\CRMModule\v1\CRM\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'required|string|max:255',
            'status' => 'nullable|string|in:new,contacted,qualified,proposal,negotiation,closed_won,closed_lost',
            'source' => 'nullable|string',
            'value' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ];
    }
}
