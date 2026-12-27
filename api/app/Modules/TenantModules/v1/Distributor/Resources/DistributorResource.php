<?php

namespace App\Modules\TenantModules\v1\Distributor\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\AccountLedger\Resources\AccountLedgerResource;
use App\Modules\TenantModules\v1\Address\Resources\AddressResource;
use App\Modules\TenantModules\v1\GstRegistrationType\Resources\GstRegistrationTypeResource;
use Illuminate\Http\Request;

class DistributorResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'gstin' => $this->gstin,
            'pan' => $this->pan,
            'contactPerson' => $this->contact_person,
            'contactNo' => $this->contact_no,
            'phone' => $this->phone,
            'email' => $this->email,
            'status' => $this->status,
            'gstRegistrationTypeId' => $this->gst_registration_type_id,
            'accountLedger' => AccountLedgerResource::make($this->whenLoaded('account_ledger')),
            'address' => AddressResource::make($this->whenLoaded('address')),
            'gstRegistrationType' => GstRegistrationTypeResource::make($this->whenLoaded('gst_registration_type')),

        ];
    }
}
