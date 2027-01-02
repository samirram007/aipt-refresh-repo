<?php

namespace App\Modules\BaseModules\v1\DistributorBook\Repositories;

use App\Modules\BaseModules\v1\DistributorBook\Contracts\DistributorBookRepositoryInterface;
use App\Modules\BaseModules\v1\DistributorBook\Models\DistributorBook;
use App\Support\Crud\BaseRepository;

class DistributorBookRepository extends BaseRepository implements DistributorBookRepositoryInterface
{
    protected string $model = DistributorBook::class;

    protected array $with = [
        'voucher_type',
        'voucher_entries.account_ledger',
        'stock_journal.stock_journal_entries.rate_unit',
        'stock_journal.stock_journal_entries.stock_item.storage_unit',
        'stock_journal.stock_journal_entries.stock_item.alternate_storage_unit',
        'stock_journal.stock_journal_entries.alternate_unit',
        'stock_journal.stock_journal_entries.stock_journal_storage_unit_entries.storage_unit',
        'voucher_party.state',
        'voucher_party.country',
        'voucher_dispatch_detail',
        'company',
        'fiscal_year',
        'voucher_references',
        'referenced_by',
    ];
}
