<?php

namespace App\Modules\TenantModules\v1\Auth\DTOs;

class RegisterDTO
{
    public string $name;

    public string $email;

    public string $password;

    public ?string $passwordConfirmation;

    public string $organizationName;

    public string $organizationSlug;

    public int $fiscalYear;

    public ?string $domain;

    public ?string $plan;

    public function __construct(array $data)
    {
        $this->name = (string) ($data['name'] ?? '');
        $this->email = (string) ($data['email'] ?? '');
        $this->password = (string) ($data['password'] ?? '');
        $this->passwordConfirmation = isset($data['passwordConfirmation'])
            ? (string) $data['passwordConfirmation']
            : (isset($data['password_confirmation']) ? (string) $data['password_confirmation'] : null);

        $organizationName = $data['organizationName'] ?? $data['organization_name'] ?? '';
        $organizationSlug = $data['organizationSlug'] ?? $data['organization_slug'] ?? '';
        $fiscalYear = $data['fiscalYear'] ?? $data['fiscal_year'] ?? date('Y');

        $this->organizationName = (string) $organizationName;
        $this->organizationSlug = strtolower((string) $organizationSlug);
        $this->fiscalYear = (int) $fiscalYear;
        $this->domain = isset($data['domain']) && $data['domain'] !== '' ? strtolower((string) $data['domain']) : null;
        $this->plan = isset($data['plan']) && $data['plan'] !== '' ? (string) $data['plan'] : null;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'passwordConfirmation' => $this->passwordConfirmation,
            'organizationName' => $this->organizationName,
            'organizationSlug' => $this->organizationSlug,
            'fiscalYear' => $this->fiscalYear,
            'domain' => $this->domain,
            'plan' => $this->plan,
        ];
    }
}
