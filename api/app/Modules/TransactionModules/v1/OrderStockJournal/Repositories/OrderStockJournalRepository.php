<?php

namespace App\Modules\TransactionModules\v1\OrderStockJournal\Repositories;

use App\Modules\TransactionModules\v1\OrderStockJournal\Contracts\OrderStockJournalRepositoryInterface;
use App\Modules\TransactionModules\v1\OrderStockJournal\Models\OrderStockJournal;
use App\Support\Crud\BaseRepository;

class OrderStockJournalRepository extends BaseRepository implements OrderStockJournalRepositoryInterface
{
    protected string $model = OrderStockJournal::class;

    protected array $with = [];
}
