<?php

namespace App\Support;

use Illuminate\Http\Request;

class TenantContext
{
    public function __construct(
        public readonly string $tenantId,
        public readonly ?string $companyId,
        public readonly string $userId,
        public readonly string $role,
        public readonly ?string $fiscalYearId = null,
        public readonly ?string $companyDatabaseId = null,
        public readonly ?string $database = null,
        public readonly string $schema = 'public',
        public readonly string $connection = 'tenant',
    ) {}

    public static function fromRequest(Request $request): self
    {
        $context = $request->attributes->get('tenant_context');

        if ($context instanceof self) {
            return $context;
        }

        $user = $request->user();
        if (! $user) {
            abort(401, 'Unauthenticated.');
        }

        return new self(
            tenantId: (string) ($user->tenantId ?? ''),
            companyId: $request->header('X-Company-Id') ?: null,
            userId: (string) $user->getKey(),
            role: (string) $user->role,
        );
    }

    public function hasCompany(): bool
    {
        return $this->companyId !== null;
    }

    public function withCompany(?string $companyId): self
    {
        return new self(
            $this->tenantId,
            $companyId,
            $this->userId,
            $this->role,
            $this->fiscalYearId,
            $this->companyDatabaseId,
            $this->database,
            $this->schema,
            $this->connection,
        );
    }
}
