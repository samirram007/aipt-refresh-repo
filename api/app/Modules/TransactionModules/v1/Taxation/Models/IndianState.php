<?php

namespace App\Modules\TransactionModules\v1\Taxation\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['state_code', 'name', 'is_union_territory'])]
#[Hidden([])]
class IndianState extends TenantBaseModel
{
    use HasFactory;

    protected $table = 'indian_states';

    protected $primaryKey = 'state_code';

    public $incrementing = false;

    protected $keyType = 'string';

    protected function casts(): array
    {
        return ['is_union_territory' => 'boolean'];
    }
}
