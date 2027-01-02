<?php

namespace App\Modules\TransactionModules\v1\OrderStockJournal\Resources;

use App\Http\Resources\SuccessCollection;

class OrderStockJournalCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            OrderStockJournalResource::collection($resource),
            $message ?? 'OrderStockJournal records fetched successfully'
        );
    }
}
