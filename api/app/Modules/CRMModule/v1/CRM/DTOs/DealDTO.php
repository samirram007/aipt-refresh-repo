<?php

namespace App\Modules\CRMModule\v1\CRM\DTOs;

use Illuminate\Support\Facades\Validator;

class DealDTO
{
    public ?int $id;

    public string $title;

    public ?int $contact_id;

    public float $value;

    public string $stage;

    public ?string $expected_close_date;

    public string $description;

    public string $assigned_to;

    public function __construct(array $data = [])
    {
        $validator = Validator::make($data, [
            'title' => 'required|string|max:255',
            'contact_id' => 'nullable|integer',
            'value' => 'required|numeric|min:0',
            'stage' => 'required|string',
            'expected_close_date' => 'nullable|date',
            'description' => 'nullable|string',
            'assigned_to' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            throw new \Exception('Validation failed: '.$validator->errors()->first());
        }

        $this->id = $data['id'] ?? null;
        $this->title = $data['title'];
        $this->contact_id = $data['contact_id'] ?? null;
        $this->value = $data['value'];
        $this->stage = $data['stage'];
        $this->expected_close_date = $data['expected_close_date'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->assigned_to = $data['assigned_to'];
    }
}
