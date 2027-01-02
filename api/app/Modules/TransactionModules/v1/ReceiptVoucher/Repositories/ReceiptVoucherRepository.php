<?php

namespace App\Modules\TransactionModules\v1\ReceiptVoucher\Repositories;

use App\Modules\TransactionModules\v1\ReceiptVoucher\Contracts\ReceiptVoucherRepositoryInterface;
use App\Modules\TransactionModules\v1\ReceiptVoucher\Models\ReceiptVoucher;
use App\Support\Crud\BaseRepository;

class ReceiptVoucherRepository extends BaseRepository implements ReceiptVoucherRepositoryInterface
{
    protected string $model = ReceiptVoucher::class;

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
    ];
}
