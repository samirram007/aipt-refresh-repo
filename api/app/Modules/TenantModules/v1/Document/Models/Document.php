<?php

namespace App\Modules\TenantModules\v1\Document\Models;

use App\Modules\TenantModules\v1\DocumentUser\Models\DocumentUser;
use App\Support\TenantBaseModel;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'tenant_id',
    'title',
    'content',
    'owner_id',
    'company_id',
    'branch_id',
    'fiscal_year_id',
    'voucher_id',
    'document_type',
    'document_status',
    'link',
    'file_path',
    'file_name',
    'file_size',
    'mime_type',
    'created_by',
    'updated_by',
])]
#[Hidden(['file_path'])]
class Document extends TenantBaseModel
{
    use HasFactory;
    use HasUuids;
    use SoftDeletes;

    protected $table = 'documents';

    protected $attributes = [
        'document_type' => 'general',
        'document_status' => 'draft',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function shares(): HasMany
    {
        return $this->hasMany(DocumentUser::class, 'document_id');
    }

    /**
     * Restrict a query to documents the tenant context is allowed to see.
     * Admins see every document in the tenant; other users see their own
     * documents and documents shared with them.
     */
    public function scopeVisibleTo(Builder $query, TenantContext $context): Builder
    {
        return $query
            ->where('tenant_id', $context->tenantId)
            ->where(function (Builder $where) use ($context) {
                $where->where('owner_id', $context->userId);

                if ($context->role === 'admin') {
                    $where->orWhereNotNull('id');
                } else {
                    $sharedIds = DocumentUser::query()
                        ->where('tenant_id', $context->tenantId)
                        ->where('user_id', $context->userId)
                        ->select('document_id');

                    $where->orWhereIn('id', $sharedIds);
                }
            });
    }

    public function isOwnedBy(TenantContext $context): bool
    {
        return $this->owner_id === $context->userId;
    }

    public function isAdmin(TenantContext $context): bool
    {
        return $context->role === 'admin';
    }
}
