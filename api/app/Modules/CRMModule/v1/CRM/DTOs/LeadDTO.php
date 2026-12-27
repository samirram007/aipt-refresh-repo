<?php

namespace App\Modules\CRMModule\v1\CRM\DTOs;

use Illuminate\Support\Facades\Validator;

class LeadDTO
{
    public ?int $id;

    public string $first_name;

    public string $last_name;

    public ?string $email;

    public ?string $phone;

    public string $company;

    public string $status;

    public float $value;

    public string $source;

    public function __construct(array $data = [])
    {
        $validator = Validator::make($data, [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'required|string|max:255',
            'status' => 'required|string',
            'value' => 'required|numeric|min:0',
            'source' => 'required|string',
        ]);

        if ($validator->fails()) {
            throw new \Exception('Validation failed: '.$validator->errors()->first());
        }

        $this->id = $data['id'] ?? null;
        $this->first_name = $data['first_name'];
        $this->last_name = $data['last_name'];
        $this->email = $data['email'] ?? null;
        $this->phone = $data['phone'] ?? null;
        $this->company = $data['company'];
        $this->status = $data['status'];
        $this->value = $data['value'];
        $this->source = $data['source'];
    }
}
