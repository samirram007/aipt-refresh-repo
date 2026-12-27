<?php

namespace App\Modules\CentralModule\v1\Language\Models;

use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'name',
    'code',
    'locale',
    'direction',
    'flag',
    'is_default',

])]
#[Hidden([])]
class Language extends CentralBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'languages';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',

        ];
    }
}
