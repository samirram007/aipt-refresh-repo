<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditContext
{
    public function __construct(
        public string $userId,
        public ?string $companyId = null,
        public ?string $ipAddress = null,
        public ?string $userAgent = null,
        public bool $isAdmin = false,
    ) {}

    public static function fromRequest(Request $request): self
    {
        $user = $request->user() ?? Auth::guard('tenant')->user() ?? Auth::user();
        $userId = $user?->getAuthIdentifier();

        if (! $userId) {
            abort(401, 'Authenticated user context is required.');
        }

        $company = $request->attributes->get('tenant_company');
        $companyId = $request->header('X-Company-Id') ?: ($company?->id ?? $request->input('companyId') ?? $user?->tenantId);

        $role = strtolower((string) ($user?->role ?? ''));
        $isAdmin = in_array($role, ['admin', 'super_admin', 'platform_admin', 'owner', 'developer'], true);

        return new self(
            userId: (string) $userId,
            companyId: $companyId ? (string) $companyId : null,
            ipAddress: $request->ip(),
            userAgent: $request->userAgent(),
            isAdmin: $isAdmin,
        );
    }

    public static function fromArray(array $values): self
    {
        if (empty($values['userId'])) {
            throw new \InvalidArgumentException('AuditContext requires userId.');
        }

        return new self(
            userId: (string) $values['userId'],
            companyId: isset($values['companyId']) ? (string) $values['companyId'] : null,
            ipAddress: $values['ipAddress'] ?? null,
            userAgent: $values['userAgent'] ?? null,
            isAdmin: (bool) ($values['isAdmin'] ?? false),
        );
    }
}
