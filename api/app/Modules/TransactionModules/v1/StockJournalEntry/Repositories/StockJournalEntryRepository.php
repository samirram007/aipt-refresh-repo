<?php

namespace App\Modules\TransactionModules\v1\StockJournalEntry\Repositories;

use App\Modules\TransactionModules\v1\StockJournalEntry\Contracts\StockJournalEntryRepositoryInterface;
use App\Modules\TransactionModules\v1\StockJournalEntry\Models\StockJournalEntry;
use App\Support\Crud\BaseRepository;

class StockJournalEntryRepository extends BaseRepository implements StockJournalEntryRepositoryInterface
{
    protected string $model = StockJournalEntry::class;

    protected array $with = [
        'rate_unit',
    ];
}
