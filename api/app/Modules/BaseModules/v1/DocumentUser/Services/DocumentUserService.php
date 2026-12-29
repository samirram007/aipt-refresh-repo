<?php

namespace App\Modules\BaseModules\v1\DocumentUser\Services;

use App\Modules\BaseModules\v1\Document\Models\Document;
use App\Modules\BaseModules\v1\DocumentUser\Contracts\DocumentUserServiceInterface;
use App\Modules\BaseModules\v1\DocumentUser\Models\DocumentUser;
use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Support\TenantContext;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DocumentUserService implements DocumentUserServiceInterface
{
    public function listForDocument(TenantContext $context, string $documentId): Collection
    {
        $this->findVisibleDocument($context, $documentId);

        $shares = DocumentUser::query()
            ->where('tenant_id', $context->tenantId)
            ->where('document_id', $documentId)
            ->orderBy('created_at')
            ->get();

        $this->attachUserInfo($shares);

        return $shares;
    }

    public function share(TenantContext $context, string $documentId, array $data): DocumentUser
    {
        $document = $this->findVisibleDocument($context, $documentId);
        $this->assertCanManage($document, $context);

        $userId = (string) $data['userId'];

        if ($userId === $document->owner_id) {
            abort(422, 'The document owner already has full access.');
        }

        $this->assertTenant($context->tenantId, $userId);

        $share = DocumentUser::query()->updateOrCreate(
            [
                'document_id' => $document->id,
                'user_id' => $userId,
            ],
            [
                'tenant_id' => $context->tenantId,
                'access_level' => $data['accessLevel'] ?? 'view',
                'created_by' => $context->userId,
            ],
        );

        $this->attachUserInfo(collect([$share]));

        return $share;
    }

    public function updateShare(TenantContext $context, string $documentId, string $userId, array $data): DocumentUser
    {
        $document = $this->findVisibleDocument($context, $documentId);
        $this->assertCanManage($document, $context);

        $share = $this->findShare($context, $documentId, $userId);
        $share->update(['access_level' => $data['accessLevel']]);

        $this->attachUserInfo(collect([$share]));

        return $share->fresh();
    }

    public function removeShare(TenantContext $context, string $documentId, string $userId): bool
    {
        $document = $this->findVisibleDocument($context, $documentId);
        $this->assertCanManage($document, $context);

        $share = $this->findShare($context, $documentId, $userId);

        return (bool) $share->delete();
    }

    private function findVisibleDocument(TenantContext $context, string $documentId): Document
    {
        $document = Document::query()
            ->visibleTo($context)
            ->whereKey($documentId)
            ->first();

        if (! $document) {
            abort(404, 'Document not found.');
        }

        return $document;
    }

    private function findShare(TenantContext $context, string $documentId, string $userId): DocumentUser
    {
        $share = DocumentUser::query()
            ->where('tenant_id', $context->tenantId)
            ->where('document_id', $documentId)
            ->where('user_id', $userId)
            ->first();

        if (! $share) {
            abort(404, 'Document share not found.');
        }

        return $share;
    }

    private function assertCanManage(Document $document, TenantContext $context): void
    {
        if ($document->isAdmin($context) || $document->isOwnedBy($context)) {
            return;
        }

        $accessLevel = DocumentUser::query()
            ->where('tenant_id', $context->tenantId)
            ->where('document_id', $document->id)
            ->where('user_id', $context->userId)
            ->value('access_level');

        if ($accessLevel !== 'manage') {
            abort(403, 'You do not have permission to manage sharing for this document.');
        }
    }

    private function assertTenant(string $tenantId, string $userId): void
    {
        if (! Str::isUuid($userId)) {
            abort(422, 'The selected user does not belong to this tenant.');
        }

        $tenant = Company::query()->find($tenantId);
        $domain = $tenant?->subdomain;

        $exists = User::query()
            ->where('id', $userId)
            ->where('domain', $domain)
            ->exists();

        if (! $exists) {
            abort(422, 'The selected user does not belong to this tenant.');
        }
    }

    /**
     * @param  Collection<int, DocumentUser>  $shares
     */
    private function attachUserInfo(Collection $shares): void
    {
        $userIds = $shares->pluck('user_id')->filter()->unique()->values()->filter(fn ($id) => Str::isUuid((string) $id))->values();

        if ($userIds->isEmpty()) {
            return;
        }

        $users = User::query()->whereIn('id', $userIds)->get()->keyBy('id');

        foreach ($shares as $share) {
            $user = $users->get($share->user_id);
            $share->setAttribute('user_name', $user?->name);
            $share->setAttribute('user_email', $user?->email);
        }
    }
}
