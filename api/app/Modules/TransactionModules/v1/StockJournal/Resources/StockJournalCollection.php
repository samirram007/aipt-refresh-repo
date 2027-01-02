<?php

namespace App\Modules\TransactionModules\v1\StockJournal\Resources;

use App\Http\Resources\SuccessCollection;

class StockJournalCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockJournalResource::collection($resource),
            $message ?? 'StockJournal records fetched successfully'
        );
    }
}
