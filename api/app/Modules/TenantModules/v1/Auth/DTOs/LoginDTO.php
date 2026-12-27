<?php

namespace App\Modules\TenantModules\v1\Auth\DTOs;

class LoginDTO
{
    public string $email;

    public string $password;

    public function __construct(array $data)
    {
        $this->email = $data['email'];
        $this->password = $data['password'];
    }
}
