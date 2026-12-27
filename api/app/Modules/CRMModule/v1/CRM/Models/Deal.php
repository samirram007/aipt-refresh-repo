<?php

namespace App\Modules\CRMModule\v1\CRM\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'contact_id', 'value', 'stage', 'expected_close_date', 'description', 'assigned_to'])]
#[Hidden([])]
class Deal extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'expected_close_date' => 'date',
        ];
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public const STAGES = [
        'prospecting' => 'Prospecting',
        'qualification' => 'Qualification',
        'needs_analysis' => 'Needs Analysis',
        'proposal' => 'Proposal',
        'negotiation' => 'Negotiation',
        'closed_won' => 'Closed Won',
        'closed_lost' => 'Closed Lost',
    ];
}
