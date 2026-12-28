<?php

namespace App\Modules\BaseModules\v1\Address\Resources;

use App\Enums\AddressType;
use App\Http\Resources\SuccessResource;
use Illuminate\Http\Request;

class AddressResource extends SuccessResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'line1' => $this->line1,
            'line2' => $this->line2,
            'landmark' => $this->landmark,
            'postOffice' => $this->post_office,
            'district' => $this->district,
            'city' => $this->city,
            'stateId' => $this->state_id,
            'state' => $this->whenLoaded('state', fn () => [
                'id' => $this->state->id,
                'name' => $this->state->name,
                'code' => $this->state->code,
                'gst_code' => $this->state->gst_code,
            ]),
            'countryId' => $this->country_id,
            'country' => $this->whenLoaded('country', fn () => [
                'id' => $this->country->id,
                'name' => $this->country->name,
                'iso_code' => $this->country->iso_code,
            ]),
            'postalCode' => $this->postal_code,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'addressType' => $this->address_type ? (AddressType::tryFrom($this->address_type)?->value ?? $this->address_type) : null,
            'isPrimary' => $this->is_primary,
            'addressable' => $this->addressable_id ? [
                'id' => $this->addressable_id,
                'type' => $this->addressable_type ? class_basename($this->addressable_type) : null,
            ] : null,
        ];
    }
}
