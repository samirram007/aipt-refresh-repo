<?php

namespace App\Modules\TenantModules\v1\DocumentUser\Database\Seeders;

use App\Modules\TenantModules\v1\Document\Models\Document;
use App\Modules\TenantModules\v1\DocumentUser\Models\DocumentUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DocumentUserSeeder extends Seeder
{
    public function run(): void
    {
        $document = Document::query()->first();

        if (! $document) {
            return;
        }

        DocumentUser::query()->create([
            'tenant_id' => $document->tenant_id,
            'document_id' => $document->id,
            'user_id' => (string) Str::uuid7(),
            'access_level' => 'view',
        ]);
    }
}
