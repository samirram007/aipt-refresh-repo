<?php

namespace App\Modules\TenantModules\v1\DocumentUser\Resources;

use App\Modules\TenantModules\v1\DocumentUser\Models\DocumentUser;

class DocumentUserResource
{
    /**
     * @param  DocumentUser  $resource
     * @return array<string, mixed>
     */
    public static function make(mixed $resource): array
    {
        return [
            'id' => $resource->id,
            'documentId' => $resource->document_id,
            'userId' => $resource->user_id,
            'userName' => $resource->user_name ?? null,
            'userEmail' => $resource->user_email ?? null,
            'accessLevel' => $resource->access_level,
            'createdBy' => $resource->created_by,
            'createdAt' => $resource->created_at?->toISOString(),
        ];
    }

    /**
     * @param  iterable<int, DocumentUser>  $shares
     * @return list<array<string, mixed>>
     */
    public static function collection(iterable $shares): array
    {
        $items = [];

        foreach ($shares as $share) {
            $items[] = self::make($share);
        }

        return $items;
    }
}
