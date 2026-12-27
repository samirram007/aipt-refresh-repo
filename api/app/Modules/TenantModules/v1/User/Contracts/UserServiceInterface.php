<?php

namespace App\Modules\TenantModules\v1\User\Contracts;

use App\Modules\TenantModules\v1\User\Models\UserAccount;
use Illuminate\Database\Eloquent\Collection;

interface UserServiceInterface
{
    public function getAll(): Collection;

    public function getById(string $id): UserAccount;

    public function store(array $data): UserAccount;

    public function findOrCreateSocialUser($socialUser, string $provider): UserAccount;

    public function update(array $data, string $id): UserAccount;

    public function delete(string $id): bool;
}
