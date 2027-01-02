<?php

namespace App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Repositories;

use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Contracts\StockJournalStorageUnitEntryRepositoryInterface;
use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Models\StockJournalStorageUnitEntry;
use App\Support\Crud\BaseRepository;

class StockJournalStorageUnitEntryRepository extends BaseRepository implements StockJournalStorageUnitEntryRepositoryInterface
{
    protected string $model = StockJournalStorageUnitEntry::class;

    protected array $with = [];
}
