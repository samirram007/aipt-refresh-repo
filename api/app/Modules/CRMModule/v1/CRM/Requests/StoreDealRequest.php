<?php

namespace App\Modules\CRMModule\v1\CRM\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'contact_id' => 'nullable|uuid|exists:contacts,id',
            'value' => 'nullable|numeric|min:0',
            'stage' => 'nullable|string|in:prospecting,qualification,needs_analysis,proposal,negotiation,closed_won,closed_lost',
            'expected_close_date' => 'nullable|date',
            'description' => 'nullable|string',
        ];
    }
}
