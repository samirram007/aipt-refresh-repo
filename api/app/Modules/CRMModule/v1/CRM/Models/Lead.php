<?php

namespace App\Modules\CRMModule\v1\CRM\Models;

use App\Support\TenantBaseModel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['first_name', 'last_name', 'email', 'phone', 'company', 'status', 'source', 'value', 'notes', 'assigned_to'])]
#[Hidden([])]
class Lead extends TenantBaseModel
{
    use HasFactory, HasUuids;

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
        ];
    }

    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'qualified' => 'Qualified',
        'proposal' => 'Proposal',
        'negotiation' => 'Negotiation',
        'closed_won' => 'Closed Won',
        'closed_lost' => 'Closed Lost',
    ];

    public const SOURCES = [
        'website' => 'Website',
        'referral' => 'Referral',
        'cold_call' => 'Cold Call',
        'email' => 'Email',
        'social_media' => 'Social Media',
        'other' => 'Other',
    ];
}
