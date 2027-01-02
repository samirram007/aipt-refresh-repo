<?php

namespace App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Resources;

use App\Http\Resources\SuccessCollection;

class StockJournalStorageUnitEntryCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockJournalStorageUnitEntryResource::collection($resource),
            $message ?? 'StockJournalStorageUnitEntry records fetched successfully'
        );
    }
}
