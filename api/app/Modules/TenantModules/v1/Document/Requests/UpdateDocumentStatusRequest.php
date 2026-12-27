<?php

namespace App\Modules\TenantModules\v1\Document\Requests;

use App\Modules\TenantModules\v1\Document\Support\DocumentMeta;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDocumentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'documentStatus' => ['required', Rule::in(DocumentMeta::statusValues())],
        ];
    }
}
