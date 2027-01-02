<?php

namespace App\Modules\TransactionModules\v1\StockJournal\Repositories;

use App\Modules\TransactionModules\v1\StockJournal\Contracts\StockJournalRepositoryInterface;
use App\Modules\TransactionModules\v1\StockJournal\Models\StockJournal;
use App\Support\Crud\BaseRepository;

class StockJournalRepository extends BaseRepository implements StockJournalRepositoryInterface
{
    protected string $model = StockJournal::class;

    protected array $with = [];
}
