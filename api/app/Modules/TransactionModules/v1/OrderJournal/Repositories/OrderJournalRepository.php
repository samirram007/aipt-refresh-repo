<?php

namespace App\Modules\TransactionModules\v1\OrderJournal\Repositories;

use App\Modules\TransactionModules\v1\OrderJournal\Contracts\OrderJournalRepositoryInterface;
use App\Modules\TransactionModules\v1\OrderJournal\Models\OrderJournal;
use App\Support\Crud\BaseRepository;

class OrderJournalRepository extends BaseRepository implements OrderJournalRepositoryInterface
{
    protected string $model = OrderJournal::class;

    protected array $with = [];
}
