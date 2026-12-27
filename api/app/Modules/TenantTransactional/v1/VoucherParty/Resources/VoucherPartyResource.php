<?php

namespace App\Modules\TenantTransactional\v1\VoucherParty\Resources;

use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Country\Resources\CountryResource;
use App\Modules\TenantModules\v1\State\Resources\StateResource;
use App\Modules\TenantTransactional\v1\Voucher\Resources\VoucherResource;
use Illuminate\Http\Request;

class VoucherPartyResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'mailingName' => $this->mailing_name,
            'line1' => $this->line1,
            'line2' => $this->line2,
            'line3' => $this->line3,
            'stateId' => $this->state_id,
            'state' => StateResource::make($this->whenLoaded('state')),
            'countryId' => $this->country_id,
            'country' => CountryResource::make($this->whenLoaded('country')),
            'gstRegistrationTypeId' => $this->gst_registration_type_id,
            'gstin' => $this->gstin,
            'placeOfSupplyStateId' => $this->place_of_supply_state_id,
            'voucherId' => $this->voucher_id,
            'voucher' => VoucherResource::make($this->whenLoaded('voucher')),
        ];

    }
}
