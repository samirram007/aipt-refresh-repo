<?php

namespace App\Modules\CentralModule\v1\AppModuleFeature\Models;

use App\Modules\BaseModules\v1\RolePermission\Models\RolePermission;
use App\Modules\CentralModule\v1\AppModule\Models\AppModule;
use App\Support\CentralBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'app_module_id',
    'name',
    'code',
    'description',
    'status',
    'action',
    'icon',

])]
#[Hidden([])]
class AppModuleFeature extends CentralBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'app_module_features';

    protected function casts(): array
    {
        return [
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(AppModule::class, 'app_module_id', 'id');
    }

    public function role_permissions(): HasMany
    {
        return $this->hasMany(RolePermission::class, 'app_module_feature_id', 'id');
    }
}
