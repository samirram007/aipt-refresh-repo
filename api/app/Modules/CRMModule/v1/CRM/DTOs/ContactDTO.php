<?php

namespace App\Modules\CRMModule\v1\CRM\DTOs;

use Illuminate\Support\Facades\Validator;

class ContactDTO
{
    public ?int $id;

    public string $first_name;

    public string $last_name;

    public ?string $email;

    public ?string $phone;

    public ?string $company;

    public string $type;

    public ?string $address;

    public ?string $city;

    public ?string $state;

    public ?string $zip_code;

    public ?string $country;

    public ?string $notes;

    public function __construct(array $data = [])
    {
        $validator = Validator::make($data, [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'type' => 'required|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            throw new \Exception('Validation failed: '.$validator->errors()->first());
        }

        $this->id = $data['id'] ?? null;
        $this->first_name = $data['first_name'];
        $this->last_name = $data['last_name'];
        $this->email = $data['email'] ?? null;
        $this->phone = $data['phone'] ?? null;
        $this->company = $data['company'] ?? null;
        $this->type = $data['type'];
        $this->address = $data['address'] ?? null;
        $this->city = $data['city'] ?? null;
        $this->state = $data['state'] ?? null;
        $this->zip_code = $data['zip_code'] ?? null;
        $this->country = $data['country'] ?? null;
        $this->notes = $data['notes'] ?? null;
    }
}
