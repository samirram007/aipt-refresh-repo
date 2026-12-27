<?php

namespace App\Modules\TenantModules\v1\DocumentUser\Tests\Feature;

use App\Modules\TenantModules\v1\DocumentUser\Models\DocumentUser;
use Tests\TestCase;

class DocumentUserTest extends TestCase
{
    public function test_document_user_model_is_mapped_to_the_tenant_database(): void
    {
        $share = new DocumentUser;

        $this->assertSame('tenant', $share->getConnectionName());
        $this->assertSame('document_users', $share->getTable());
    }
}
