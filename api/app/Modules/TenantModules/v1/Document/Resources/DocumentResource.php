<?php

namespace App\Modules\TenantModules\v1\Document\Resources;

use App\Modules\TenantModules\v1\Document\Models\Document;

class DocumentResource
{
    /**
     * @param  Document  $resource
     * @return array<string, mixed>
     */
    public static function make(mixed $resource): array
    {
        $shares = null;

        if ($resource->relationLoaded('shares')) {
            $shares = $resource->shares->map(static fn ($share) => [
                'id' => $share->id,
                'documentId' => $share->document_id,
                'userId' => $share->user_id,
                'userName' => $share->user_name ?? null,
                'userEmail' => $share->user_email ?? null,
                'accessLevel' => $share->access_level,
                'createdBy' => $share->created_by,
                'createdAt' => $share->created_at?->toISOString(),
            ])->values()->all();
        }

        return [
            'id' => $resource->id,
            'title' => $resource->title,
            'content' => $resource->content,
            'documentType' => $resource->document_type,
            'documentStatus' => $resource->document_status,
            'ownerId' => $resource->owner_id,
            'ownerName' => $resource->owner_name ?? null,
            'companyId' => $resource->company_id,
            'branchId' => $resource->branch_id,
            'fiscalYearId' => $resource->fiscal_year_id,
            'voucherId' => $resource->voucher_id,
            'link' => $resource->link,
            'fileName' => $resource->file_name,
            'fileSize' => $resource->file_size !== null ? (int) $resource->file_size : null,
            'mimeType' => $resource->mime_type,
            'hasFile' => $resource->file_path !== null,
            'downloadUrl' => $resource->file_path ? '/api/v1/documents/'.$resource->id.'/download' : null,
            'createdBy' => $resource->created_by,
            'updatedBy' => $resource->updated_by,
            'createdAt' => $resource->created_at?->toISOString(),
            'updatedAt' => $resource->updated_at?->toISOString(),
            'shares' => $shares,
        ];
    }

    /**
     * @param  iterable<int, Document>  $documents
     * @return list<array<string, mixed>>
     */
    public static function collection(iterable $documents): array
    {
        $items = [];

        foreach ($documents as $document) {
            $items[] = self::make($document);
        }

        return $items;
    }
}
