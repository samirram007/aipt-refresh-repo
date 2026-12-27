<?php

namespace App\Modules\CentralModule\v1\CompanyType\Models;

use App\Enums\ActiveInactive;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'code',
    'description',
    'status',
])]
#[Hidden([])]
class CompanyType extends CentralBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'company_types';

    protected $primaryKey = 'id';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'status' => ActiveInactive::class,
        ];
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }
}
