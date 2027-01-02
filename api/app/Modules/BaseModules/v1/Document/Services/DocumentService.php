<?php

namespace App\Modules\BaseModules\v1\Document\Services;

use App\Modules\BaseModules\v1\Document\Contracts\DocumentServiceInterface;
use App\Modules\BaseModules\v1\Document\Models\Document;
use App\Modules\BaseModules\v1\Document\Support\DocumentMeta;
use App\Modules\BaseModules\v1\DocumentUser\Models\DocumentUser;
use App\Modules\BaseModules\v1\User\Models\User;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Support\TenantContext;
use App\Support\TenantStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DocumentService implements DocumentServiceInterface
{
    public function list(TenantContext $context, array $filters = []): array
    {
        $perPage = max(1, min(100, (int) ($filters['perPage'] ?? 15)));
        $page = max(1, (int) ($filters['page'] ?? 1));

        $sortMap = [
            'title' => 'title',
            'documentType' => 'document_type',
            'documentStatus' => 'document_status',
            'createdAt' => 'created_at',
            'updatedAt' => 'updated_at',
        ];
        $sortColumn = $sortMap[$filters['sortBy'] ?? 'createdAt'] ?? 'created_at';
        $sortDirection = strtolower((string) ($filters['sortDir'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $query = Document::query()
            ->visibleTo($context)
            ->with('shares');

        if (! empty($filters['search'])) {
            $search = (string) $filters['search'];
            $likeOperator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

            $query->where(function (Builder $where) use ($search, $likeOperator) {
                $where->where('title', $likeOperator, '%'.$search.'%')
                    ->orWhere('content', $likeOperator, '%'.$search.'%');
            });
        }

        if (! empty($filters['documentType'])) {
            $query->where('document_type', $filters['documentType']);
        }

        if (! empty($filters['documentStatus'])) {
            $query->where('document_status', $filters['documentStatus']);
        }

        if (! empty($filters['ownerId'])) {
            $query->where('owner_id', $filters['ownerId']);
        }

        if (! empty($filters['voucherId'])) {
            $query->where('voucher_id', $filters['voucherId']);
        }

        if (! empty($filters['companyId'])) {
            $query->where('company_id', $filters['companyId']);
        }

        $paginator = $query
            ->orderBy($sortColumn, $sortDirection)
            ->paginate($perPage, ['*'], 'page', $page);

        $items = $paginator->getCollection();
        $this->attachUserInfo($items);

        return [
            'items' => $items,
            'meta' => [
                'currentPage' => $paginator->currentPage(),
                'lastPage' => $paginator->lastPage(),
                'perPage' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ];
    }

    public function getById(TenantContext $context, string $id): Document
    {
        $document = $this->findVisibleDocument($context, $id);
        $this->attachUserInfo(collect([$document]));

        return $document;
    }

    public function store(TenantContext $context, array $data, ?UploadedFile $file = null): Document
    {
        $ownerId = $this->resolveOwnerId($context, $data);

        if (! empty($data['companyId'])) {
            $this->assertCompanyBelongsToTenant($context->tenantId, (string) $data['companyId']);
        }

        $document = Document::query()->create([
            'tenant_id' => $context->tenantId,
            'title' => $data['title'],
            'content' => $data['content'] ?? null,
            'owner_id' => $ownerId,
            'company_id' => $data['companyId'] ?? null,
            'branch_id' => $data['branchId'] ?? null,
            'fiscal_year_id' => $data['fiscalYearId'] ?? null,
            'voucher_id' => $data['voucherId'] ?? null,
            'document_type' => $data['documentType'] ?? 'general',
            'document_status' => $data['documentStatus'] ?? 'draft',
            'link' => $data['link'] ?? null,
            'created_by' => $context->userId,
            'updated_by' => $context->userId,
        ]);

        if ($file) {
            $this->attachFile($context, $document, $file);
        }

        $this->attachUserInfo(collect([$document->fresh()->load('shares')]));

        return $document;
    }

    public function update(TenantContext $context, string $id, array $data, ?UploadedFile $file = null): Document
    {
        $document = $this->findVisibleDocument($context, $id);
        $this->assertCanEdit($document, $context);

        if (array_key_exists('ownerId', $data) && $data['ownerId'] && $data['ownerId'] !== $document->owner_id) {
            if (! $document->isAdmin($context) && ! $document->isOwnedBy($context)) {
                abort(403, 'Only the owner can transfer this document.');
            }

            $this->assertTenant($context->tenantId, (string) $data['ownerId']);
            $document->owner_id = (string) $data['ownerId'];
        }

        if (! empty($data['companyId'])) {
            $this->assertCompanyBelongsToTenant($context->tenantId, (string) $data['companyId']);
        }

        if (isset($data['documentStatus']) && $data['documentStatus'] !== $document->document_status) {
            $this->assertTransition($document->document_status, (string) $data['documentStatus']);
        }

        $map = [
            'title' => 'title',
            'content' => 'content',
            'documentType' => 'document_type',
            'documentStatus' => 'document_status',
            'companyId' => 'company_id',
            'branchId' => 'branch_id',
            'fiscalYearId' => 'fiscal_year_id',
            'voucherId' => 'voucher_id',
            'link' => 'link',
        ];

        foreach ($map as $input => $column) {
            if (array_key_exists($input, $data)) {
                $document->{$column} = $data[$input];
            }
        }

        $document->updated_by = $context->userId;
        $document->save();

        if ($file) {
            $this->attachFile($context, $document, $file);
        }

        $this->attachUserInfo(collect([$document->fresh()->load('shares')]));

        return $document;
    }

    public function uploadFile(TenantContext $context, string $id, UploadedFile $file): Document
    {
        $document = $this->findVisibleDocument($context, $id);
        $this->assertCanEdit($document, $context);

        $this->attachFile($context, $document, $file);
        $this->attachUserInfo(collect([$document->fresh()->load('shares')]));

        return $document;
    }

    public function changeStatus(TenantContext $context, string $id, string $status): Document
    {
        $document = $this->findVisibleDocument($context, $id);
        $this->assertCanEdit($document, $context);
        $this->assertTransition($document->document_status, $status);

        $document->update([
            'document_status' => $status,
            'updated_by' => $context->userId,
        ]);

        $this->attachUserInfo(collect([$document->fresh()->load('shares')]));

        return $document;
    }

    public function delete(TenantContext $context, string $id): bool
    {
        $document = $this->findVisibleDocument($context, $id);

        if (! $document->isAdmin($context) && ! $document->isOwnedBy($context)) {
            abort(403, 'You do not have permission to delete this document.');
        }

        if ($document->file_path) {
            TenantStorage::configure($context->tenantId);
            TenantStorage::disk()->delete($document->file_path);
        }

        return (bool) $document->delete();
    }

    public function meta(TenantContext $context): array
    {
        $meta = DocumentMeta::toArray();

        $statusCounts = Document::query()
            ->visibleTo($context)
            ->selectRaw('document_status, count(*) as aggregate')
            ->groupBy('document_status')
            ->pluck('aggregate', 'document_status')
            ->map(fn ($count) => (int) $count)
            ->all();

        $typeCounts = Document::query()
            ->visibleTo($context)
            ->selectRaw('document_type, count(*) as aggregate')
            ->groupBy('document_type')
            ->pluck('aggregate', 'document_type')
            ->map(fn ($count) => (int) $count)
            ->all();

        $byStatus = [];
        foreach (array_keys(DocumentMeta::STATUSES) as $status) {
            $byStatus[$status] = $statusCounts[$status] ?? 0;
        }

        $byType = [];
        foreach (array_keys(DocumentMeta::TYPES) as $type) {
            $byType[$type] = $typeCounts[$type] ?? 0;
        }

        $meta['counts'] = [
            'total' => array_sum($byStatus),
            'byStatus' => $byStatus,
            'byType' => $byType,
        ];

        return $meta;
    }

    public function download(TenantContext $context, string $id): array
    {
        $document = $this->findVisibleDocument($context, $id);

        if (! $document->file_path) {
            abort(404, 'No file is attached to this document.');
        }

        TenantStorage::configure($context->tenantId);

        if (! TenantStorage::disk()->exists($document->file_path)) {
            abort(404, 'Document file not found.');
        }

        return [
            'document' => $document,
            'path' => $document->file_path,
            'name' => $document->file_name ?: basename($document->file_path),
        ];
    }

    public function shareableUsers(TenantContext $context, string $search = ''): array
    {
        return User::query()
            ->where('company_id', $context->tenantId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($where) use ($search) {
                    $where->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->limit(50)
            ->get()
            ->map(static fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ])
            ->values()
            ->all();
    }

    private function findVisibleDocument(TenantContext $context, string $id): Document
    {
        $document = Document::query()
            ->visibleTo($context)
            ->with('shares')
            ->whereKey($id)
            ->first();

        if (! $document) {
            abort(404, 'Document not found.');
        }

        return $document;
    }

    private function assertCanEdit(Document $document, TenantContext $context): void
    {
        if ($document->isAdmin($context) || $document->isOwnedBy($context)) {
            return;
        }

        $accessLevel = DocumentUser::query()
            ->where('tenant_id', $context->tenantId)
            ->where('document_id', $document->id)
            ->where('user_id', $context->userId)
            ->value('access_level');

        if (! in_array($accessLevel, ['edit', 'manage'], true)) {
            abort(403, 'You do not have edit access to this document.');
        }
    }

    private function assertTransition(string $from, string $to): void
    {
        if (! DocumentMeta::canTransition($from, $to)) {
            abort(422, "Document status cannot change from '{$from}' to '{$to}'.");
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveOwnerId(TenantContext $context, array $data): string
    {
        $ownerId = ! empty($data['ownerId']) ? (string) $data['ownerId'] : $context->userId;

        $this->assertTenant($context->tenantId, $ownerId);

        return $ownerId;
    }

    private function assertTenant(string $tenantId, string $userId): void
    {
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

    private function assertCompanyBelongsToTenant(string $tenantId, string $companyId): void
    {
        $exists = Company::query()
            ->where('id', $companyId)
            ->where('tenant_id', $tenantId)
            ->exists();

        if (! $exists) {
            abort(422, 'The selected company does not belong to this tenant.');
        }
    }

    private function attachFile(TenantContext $context, Document $document, UploadedFile $file): void
    {
        TenantStorage::configure($context->tenantId);

        if ($document->file_path) {
            TenantStorage::disk()->delete($document->file_path);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $storedName = Str::uuid7()->toString().'.'.$extension;
        $directory = 'documents/'.$document->id;
        $path = $file->storeAs($directory, $storedName, TenantStorage::DISK);

        if ($path === false) {
            abort(500, 'Unable to store the uploaded file.');
        }

        $document->forceFill([
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getClientMimeType(),
            'updated_by' => $context->userId,
        ])->save();
    }

    /**
     * @param  Collection<int, Document>  $documents
     */
    private function attachUserInfo(Collection $documents): void
    {
        $userIds = $documents->pluck('owner_id')->filter()->unique();

        foreach ($documents as $document) {
            foreach ($document->shares as $share) {
                $userIds->push($share->user_id);
            }
        }

        $userIds = $userIds->unique()->values()->filter(fn ($id) => Str::isUuid((string) $id))->values();

        if ($userIds->isEmpty()) {
            return;
        }

        $users = User::query()->whereIn('id', $userIds)->get()->keyBy('id');

        foreach ($documents as $document) {
            $owner = $users->get($document->owner_id);
            $document->setAttribute('owner_name', $owner?->name);

            foreach ($document->shares as $share) {
                $user = $users->get($share->user_id);
                $share->setAttribute('user_name', $user?->name);
                $share->setAttribute('user_email', $user?->email);
            }
        }
    }
}
