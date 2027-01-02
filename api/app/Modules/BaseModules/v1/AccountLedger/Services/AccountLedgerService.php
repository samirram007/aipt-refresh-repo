<?php

namespace App\Modules\BaseModules\v1\AccountLedger\Services;

use App\Modules\BaseModules\v1\AccountLedger\Contracts\AccountLedgerServiceInterface;
use App\Modules\BaseModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\BaseModules\v1\AccountLedger\Repositories\AccountLedgerRepository;
use App\Modules\BaseModules\v1\UserFiscalYear\Contracts\UserFiscalYearServiceInterface;
use Illuminate\Database\Eloquent\Collection;

class AccountLedgerService implements AccountLedgerServiceInterface
{
    protected array $ledgerableResource = [
        'account_group.account_nature',
        'ledgerable.address.state',
        'ledgerable.address.country',
    ];

    public function __construct(
        protected UserFiscalYearServiceInterface $userFiscalYearService,
        protected AccountLedgerRepository $repository,
    ) {}

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): AccountLedger
    {
        /** @var AccountLedger $record */
        $record = $this->repository->findOrFail($id);

        return $record;
    }

    public function store(array $data): AccountLedger
    {
        /** @var AccountLedger $record */
        $record = $this->repository->create($data);

        return $record->load($this->repository->getWith());
    }

    public function update(array $data, string $id): AccountLedger
    {
        /** @var AccountLedger $record */
        $record = $this->repository->update($id, $data);

        return $record->load($this->repository->getWith());
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getLedgerBalance(string $id): ?array
    {
        $ledger = AccountLedger::with('account_group.account_nature')->find($id);

        if (! $ledger) {
            return null;
        }

        $balance = $this->calculateLedgerBalance($ledger);
        $effect = $ledger->account_group?->account_nature?->accounting_effect ?? 'debit';
        $nature = strtolower($effect);

        $drCr = $nature === 'debit' ? 'DR' : 'CR';

        if ($balance < 0) {
            $balance = abs($balance);
            $drCr = $drCr === 'DR' ? 'CR' : 'DR';
        }

        return [
            'id' => $ledger->id,
            'balance' => $balance,
            'nature' => $drCr,
        ];
    }

    private function calculateLedgerBalance(AccountLedger $ledger): float
    {
        if (! auth()->check()) {
            return 0.0;
        }

        $userFiscalYear = $this->userFiscalYearService->getByUserId(auth()->id());

        if (! $userFiscalYear) {
            return 0.0;
        }

        $totals = $ledger->voucher_entries()
            ->whereHas('voucher', function ($q) use ($userFiscalYear) {
                $q->where('fiscal_year_id', $userFiscalYear->fiscal_year_id);
            })
            ->selectRaw('SUM(debit) as debitTotal, SUM(credit) as creditTotal')
            ->first();

        return (float) (($totals->debitTotal ?? 0) - ($totals->creditTotal ?? 0));
    }

    public function getPurchaseLedgers(): Collection
    {
        return $this->repository->getByGroupCodes(['PA']);
    }

    public function getSaleLedgers(): Collection
    {
        return $this->repository->getByGroupCodes(['SA']);
    }

    public function getSupplierLedgers(): Collection
    {
        return $this->repository->getByGroupCodes(['SC'], $this->ledgerableResource);
    }

    public function getDistributorLedgers(): Collection
    {
        return $this->repository->getByGroupCodes(['SD'], $this->ledgerableResource);
    }

    public function getStockInHandLedgers(): Collection
    {
        return $this->repository->getByGroupCodes(['SIH']);
    }
}
