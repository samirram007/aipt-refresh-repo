<?php

namespace App\Modules\CentralModule\v1\Company\Resources;

use App\Modules\CentralModule\v1\CompanyType\Resources\CompanyTypeResource;
use App\Modules\CentralModule\v1\Currency\Resources\CurrencyResource;
use App\Modules\CentralModule\v1\Tenant\Resources\TenantResource;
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
            'companyType' => CompanyTypeResource::make($this->whenLoaded('companyType')),
            'cinNo' => $this->cin_no,
            'tinNo' => $this->tin_no,
            'tanNo' => $this->tan_no,
            'gstNo' => $this->gst_no,
            'panNo' => $this->pan_no,
            'logo' => $this->logo,
            'currencyId' => $this->currency_id,
            'currency' => CurrencyResource::make($this->whenLoaded('currency')),
            'domain' => $this->domain,
            'subdomain' => $this->subdomain,
            'databaseName' => $this->database_name,
            'schemaName' => $this->schema_name,
            'timezone' => $this->resolvedTimezone(),
            'plan' => $this->plan,
            'ownerName' => $this->owner_name,
            'ownerEmail' => $this->owner_email,
            'settings' => $this->settings,
            'limits' => $this->limits,
            'trialEndsAt' => $this->trial_ends_at?->toISOString(),

            'status' => $this->status,
            'isGroupCompany' => (bool) ($this->is_group_company ?? false),
            'createdAt' => $this->created_at?->toISOString(),
            'updatedAt' => $this->updated_at?->toISOString(),
            'tenantId' => $this->tenant_id,
            'tenant' => TenantResource::make($this->whenLoaded('tenant')),
        ];
    }
}
