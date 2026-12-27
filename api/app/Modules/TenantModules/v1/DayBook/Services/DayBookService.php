<?php

namespace App\Modules\TenantModules\v1\DayBook\Services;

use App\Modules\TenantModules\v1\DayBook\Contracts\DayBookServiceInterface;
use App\Modules\TenantModules\v1\DayBook\Models\DayBook;
use App\Modules\TenantTransactional\v1\Voucher\Contracts\VoucherServiceInterface;
use App\Modules\TenantTransactional\v1\Voucher\Models\Voucher;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class DayBookService implements DayBookServiceInterface
{
    // protected $resource = ['voucher_entries.account_ledger', 'voucher_type', 'company'];
    protected $resource = [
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

    public function __construct(protected VoucherServiceInterface $voucherService)
    {
        // You can inject dependencies here if needed
    }

    public function getAll(): Collection
    {
        // $user = auth()->user();
        $userFiscalYear = auth()->user()->user_fiscal_year()->first();
        $startDate = $userFiscalYear->start_date;
        $endDate = $userFiscalYear->end_date;
        if (! $userFiscalYear) {
            throw new \Exception('UserFiscalYear not set for the user.');
        }
        $vouchers = Voucher::with($this->resource)
            ->where('fiscal_year_id', $userFiscalYear->fiscal_year_id)
            ->whereBetween('voucher_date', [$startDate, $endDate])
            ->get();

        return $vouchers->map(fn (Voucher $voucher) => $this->voucherService->attachLedgerInfo($voucher));
    }

    public function dayBooksSelf(): Collection
    {
        // $user = auth()->user();
        $userFiscalYear = auth()->user()->user_fiscal_year()->first();
        $startDate = $userFiscalYear->start_date;
        $endDate = $userFiscalYear->end_date;
        if (! $userFiscalYear) {
            throw new \Exception('UserFiscalYear not set for the user.');
        }
        $query = Voucher::with($this->resource)
            ->where('fiscal_year_id', $userFiscalYear->fiscal_year_id)
            ->whereBetween('voucher_date', [$startDate, $endDate])
            ->where('created_by', auth()->id());
        // Log::info('DayBooksSelf Query: ' . $query->toSql() . ' with bindings: ' . implode(', ', $query->getBindings()));

        // dd($userFiscalYear->fiscal_year_id, auth()->id());
        $vouchers = $query->get();

        return $vouchers->map(fn (Voucher $voucher) => $this->voucherService->attachLedgerInfo($voucher));
    }

    public function getById(string $id): ?DayBook
    {
        return DayBook::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): DayBook
    {
        return DayBook::create($data);
    }

    public function update(array $data, string $id): DayBook
    {
        $record = DayBook::findOrFail($id);
        $record->update($data);

        return $record->fresh();
    }

    public function delete(string $id): bool
    {
        $record = DayBook::findOrFail($id);

        return $record->delete();
    }
}
