<?php

namespace App\Modules\CRMModule\v1\CRM\Resources;

use Illuminate\Http\Request;
use Illuminate\Resources\Json\JsonResource;

class LeadResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->company,
            'status' => $this->status,
            'source' => $this->source,
            'value' => $this->value,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
        ];
    }
}
