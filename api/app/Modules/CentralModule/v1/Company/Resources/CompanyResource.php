<?php

namespace App\Modules\CentralModule\v1\Company\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'mailingName' => $this->mailing_name,
            'phoneNo' => $this->phone_no,
            'mobileNo' => $this->mobile_no,
            'email' => $this->email,
            'website' => $this->website,
            'companyTypeId' => $this->company_type_id,
            'currencyId' => $this->currency_id,
            'status' => $this->status,
            'isGroupCompany' => (bool) ($this->is_group_company ?? false),
            'createdAt' => $this->created_at?->toISOString(),
            'updatedAt' => $this->updated_at?->toISOString(),
            'tenantId' => $this->tenant_id,
        ];
    }
}
