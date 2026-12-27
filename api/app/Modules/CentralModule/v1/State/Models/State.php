<?php

namespace App\Modules\CentralModule\v1\State\Models;

use App\Modules\CentralModule\v1\Country\Models\Country;
use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name',
    'code',
    'country_id',
    'gst_code',
])]
#[Hidden([])]
class State extends CentralBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'states';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
