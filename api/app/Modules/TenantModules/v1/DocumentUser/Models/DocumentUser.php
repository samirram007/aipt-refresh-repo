<?php

namespace App\Modules\TenantModules\v1\DocumentUser\Models;

use App\Modules\TenantModules\v1\Document\Models\Document;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tenant_id',
    'document_id',
    'user_id',
    'access_level',
    'created_by',
])]
#[Hidden([])]
class DocumentUser extends TenantBaseModel
{
    use HasFactory;
    use HasUuids;

    protected $table = 'document_users';

    protected $attributes = [
        'access_level' => 'view',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');
    }
}
