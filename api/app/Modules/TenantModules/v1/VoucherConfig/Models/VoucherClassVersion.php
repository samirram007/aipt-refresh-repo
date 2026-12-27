<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoucherClassVersion extends TenantBaseModel
{
    use HasUuids;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_VALIDATED = 'validated';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_SUPERSEDED = 'superseded';

    public const STATUS_ARCHIVED = 'archived';

    protected $table = 'voucher_class_versions';

    protected $fillable = [
        'voucher_class_id',
        'version',
        'status',
        'configuration',
        'validation_errors',
        'published_at',
        'published_by',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'configuration' => 'array',
            'validation_errors' => 'array',
            'published_at' => 'datetime',
        ];
    }

    public function voucherClass(): BelongsTo
    {
        return $this->belongsTo(VoucherClass::class, 'voucher_class_id');
    }

    public function isEditable(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_VALIDATED], true);
    }
}
