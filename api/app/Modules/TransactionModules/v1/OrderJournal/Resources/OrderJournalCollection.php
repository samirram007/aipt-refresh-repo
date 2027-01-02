<?php

namespace App\Modules\TransactionModules\v1\OrderJournal\Resources;

use App\Http\Resources\SuccessCollection;

class OrderJournalCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            OrderJournalResource::collection($resource),
            $message ?? 'OrderJournal records fetched successfully'
        );
    }
}
