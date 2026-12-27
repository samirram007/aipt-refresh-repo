<?php

namespace App\Modules\CentralModule\v1\Country\Models;

use App\Modules\CentralModule\v1\State\Models\State;
use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'phone_code',
    'iso_code',

])]
#[Hidden([])]
class Country extends CentralBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'countries';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function states(): HasMany
    {
        return $this->hasMany(State::class);
    }
}
