<?php

namespace App\Modules\CentralModule\v1\AppModule\Models;

use App\Modules\CentralModule\v1\AppModuleFeature\Models\AppModuleFeature;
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
    'icon',

])]
#[Hidden([])]
class AppModule extends CentralBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'app_modules';

    protected function casts(): array
    {
        return [
        ];
    }

    public function app_module_features(): HasMany
    {
        return $this->hasMany(AppModuleFeature::class, 'app_module_id');
    }
}
