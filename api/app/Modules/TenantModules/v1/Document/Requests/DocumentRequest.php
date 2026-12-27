<?php

namespace App\Modules\TenantModules\v1\Document\Requests;

use App\Modules\TenantModules\v1\Document\Support\DocumentMeta;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DocumentRequest extends FormRequest
{
    public const FILE_RULES = ['file', 'max:20480', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,rtf,png,jpg,jpeg,gif,webp,zip'];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'title' => [$required, 'string', 'max:255'],
            'content' => ['sometimes', 'nullable', 'string'],
            'documentType' => ['sometimes', 'nullable', Rule::in(DocumentMeta::typeValues())],
            'documentStatus' => ['sometimes', 'nullable', Rule::in(DocumentMeta::statusValues())],
            'ownerId' => ['sometimes', 'nullable', 'uuid'],
            'companyId' => ['sometimes', 'nullable', 'uuid'],
            'branchId' => ['sometimes', 'nullable', 'uuid'],
            'fiscalYearId' => ['sometimes', 'nullable', 'uuid'],
            'voucherId' => ['sometimes', 'nullable', 'uuid'],
            'link' => ['sometimes', 'nullable', 'string', 'max:2048', 'url'],
            'file' => ['sometimes', 'nullable', ...self::FILE_RULES],
        ];
    }
}
