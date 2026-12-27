<?php

namespace App\Modules\TenantTransactional\v1\Journal\Models;

use App\Support\TenantTransactionBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'name',
])]
#[Hidden([])]
class Journal extends TenantTransactionBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'journals';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
