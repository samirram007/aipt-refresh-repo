<?php

namespace App\Modules\BaseModules\v1\Auth\DTOs;

class RegisterDTO
{
    public string $name;

    public string $email;

    public string $password;

    public ?string $passwordConfirmation;

    public string $tenantName;

    public string $tenantSlug;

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

        $tenantName = $data['tenantName'] ?? $data['tenant_name'] ?? '';
        $tenantSlug = $data['tenantSlug'] ?? $data['tenant_slug'] ?? '';
        $fiscalYear = $data['fiscalYear'] ?? $data['fiscal_year'] ?? date('Y');

        $this->tenantName = (string) $tenantName;
        $this->tenantSlug = strtolower((string) $tenantSlug);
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
            'tenantName' => $this->tenantName,
            'tenantSlug' => $this->tenantSlug,
            'fiscalYear' => $this->fiscalYear,
            'domain' => $this->domain,
            'plan' => $this->plan,
        ];
    }
}
