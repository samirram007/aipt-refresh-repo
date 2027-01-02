<?php

namespace App\Modules\BaseModules\v1\Document\Contracts;

use App\Modules\BaseModules\v1\Document\Models\Document;
use App\Support\TenantContext;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;

interface DocumentServiceInterface
{
    /**
     * @param  array<string, mixed>  $filters
     * @return array{items: Collection<int, Document>, meta: array<string, int>}
     */
    public function list(TenantContext $context, array $filters = []): array;

    public function getById(TenantContext $context, string $id): Document;

    /**
     * @param  array<string, mixed>  $data
     */
    public function store(TenantContext $context, array $data, ?UploadedFile $file = null): Document;

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(TenantContext $context, string $id, array $data, ?UploadedFile $file = null): Document;

    public function uploadFile(TenantContext $context, string $id, UploadedFile $file): Document;

    public function changeStatus(TenantContext $context, string $id, string $status): Document;

    public function delete(TenantContext $context, string $id): bool;

    /**
     * @return array{document: Document, path: string, name: string}
     */
    public function download(TenantContext $context, string $id): array;

    /**
     * @return array<string, mixed>
     */
    public function meta(TenantContext $context): array;

    public function shareableUsers(TenantContext $context, string $search = ''): array;
}
