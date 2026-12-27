<?php

namespace App\Modules\TenantModules\v1\FiscalYear\Models;

use App\Enums\ActiveInactive;
use App\Modules\CentralModule\v1\Company\Models\Company;
use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name',
    'start_date',
    'end_date',
    'status',
    'company_id',
    'assessment_year',

])]
#[Hidden([])]
class FiscalYear extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected $table = 'fiscal_years';

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'start_date' => 'date',
            'end_date' => 'date',
            'status' => ActiveInactive::class,
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
