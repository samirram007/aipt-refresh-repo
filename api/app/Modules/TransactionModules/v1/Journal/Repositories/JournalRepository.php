<?php

namespace App\Modules\TransactionModules\v1\Journal\Repositories;

use App\Modules\TransactionModules\v1\Journal\Contracts\JournalRepositoryInterface;
use App\Modules\TransactionModules\v1\Journal\Models\Journal;
use App\Support\Crud\BaseRepository;

class JournalRepository extends BaseRepository implements JournalRepositoryInterface
{
    protected string $model = Journal::class;

    protected array $with = [];
}
