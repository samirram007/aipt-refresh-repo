<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoucherNumberSequence extends TenantBaseModel
{
    use HasUuids;

    protected $table = 'voucher_number_sequences';

    protected $fillable = ['series_id', 'scope_key', 'current_number'];

    protected function casts(): array
    {
        return ['current_number' => 'integer'];
    }

    public function series(): BelongsTo
    {
        return $this->belongsTo(VoucherNumberingSeries::class, 'series_id');
    }
}
