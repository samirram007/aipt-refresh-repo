<?php

namespace App\Modules\TenantModules\v1\Document\Tests\Feature;

use App\Modules\TenantModules\v1\Document\Models\Document;
use Tests\TestCase;

class DocumentTest extends TestCase
{
    public function test_document_model_is_mapped_to_the_tenant_database(): void
    {
        $document = new Document;

        $this->assertSame('tenant', $document->getConnectionName());
        $this->assertSame('documents', $document->getTable());
    }
}
