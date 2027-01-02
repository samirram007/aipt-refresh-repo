<?php

namespace App\Modules\TransactionModules\v1\StockJournalEntry\Resources;

use App\Http\Resources\SuccessCollection;

class StockJournalEntryCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockJournalEntryResource::collection($resource),
            $message ?? 'StockJournalEntry records fetched successfully'
        );
    }
}
