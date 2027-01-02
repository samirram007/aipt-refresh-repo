<?php

namespace App\Modules\BaseModules\v1\Auth\Contracts;

interface AuthServiceInterface extends AuthInterface
{
    public function avatarFile(string $userId): array;

    public function domainExists(string $domain, string $exceptUserId): bool;

    public function emailTaken(string $email, string $exceptUserId): bool;

    public function updateDomain(string $userId, string $domain): void;
}
