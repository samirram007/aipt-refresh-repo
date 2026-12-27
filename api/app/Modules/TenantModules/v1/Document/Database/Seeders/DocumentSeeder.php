<?php

namespace App\Modules\TenantModules\v1\Document\Database\Seeders;

use App\Modules\TenantModules\v1\Document\Models\Document;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $tenantId = (string) Str::uuid7();
        $ownerId = (string) Str::uuid7();

        Document::query()->create([
            'tenant_id' => $tenantId,
            'title' => 'Sample Document',
            'content' => 'Sample document content.',
            'owner_id' => $ownerId,
            'document_type' => 'general',
            'document_status' => 'draft',
        ]);
    }
}
