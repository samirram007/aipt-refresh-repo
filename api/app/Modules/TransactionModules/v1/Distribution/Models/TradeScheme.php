<?php

namespace App\Modules\TransactionModules\v1\Distribution\Models;

use App\Support\TenantBaseModel;
use App\Traits\Blameable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['company_id', 'name', 'scheme_type', 'valid_from', 'valid_to', 'price_list_id', 'territory_id', 'is_active'])]
#[Hidden([])]
class TradeScheme extends TenantBaseModel
{
    use Blameable, HasFactory, HasUuids;

    protected $table = 'trade_schemes';

    protected function casts(): array
    {
        return ['valid_from' => 'date', 'valid_to' => 'date', 'is_active' => 'boolean'];
    }

    public function rules(): HasMany
    {
        return $this->hasMany(TradeSchemeRule::class, 'scheme_id');
    }
}
