<?php

namespace App\Modules\TenantModules\v1\DocumentUser\Contracts;

use App\Modules\TenantModules\v1\DocumentUser\Models\DocumentUser;
use App\Support\TenantContext;
use Illuminate\Support\Collection;

interface DocumentUserServiceInterface
{
    /**
     * @return Collection<int, DocumentUser>
     */
    public function listForDocument(TenantContext $context, string $documentId): Collection;

    /**
     * @param  array<string, mixed>  $data
     */
    public function share(TenantContext $context, string $documentId, array $data): DocumentUser;

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateShare(TenantContext $context, string $documentId, string $userId, array $data): DocumentUser;

    public function removeShare(TenantContext $context, string $documentId, string $userId): bool;
}
