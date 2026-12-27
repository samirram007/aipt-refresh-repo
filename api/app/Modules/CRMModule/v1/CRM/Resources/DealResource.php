<?php

namespace App\Modules\CRMModule\v1\CRM\Resources;

use Illuminate\Http\Request;
use Illuminate\Resources\Json\JsonResource;

class DealResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'contact_id' => $this->contact_id,
            'value' => $this->value,
            'stage' => $this->stage,
            'expected_close_date' => $this->expected_close_date,
            'description' => $this->description,
            'contact' => $this->whenLoaded('contact'),
            'created_at' => $this->created_at,
        ];
    }
}
