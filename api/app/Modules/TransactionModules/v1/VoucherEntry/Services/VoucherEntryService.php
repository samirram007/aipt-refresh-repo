<?php

namespace App\Modules\TransactionModules\v1\VoucherEntry\Services;

use App\Modules\TransactionModules\v1\Voucher\Models\Voucher;
use App\Modules\TransactionModules\v1\VoucherEntry\Contracts\VoucherEntryServiceInterface;
use App\Modules\TransactionModules\v1\VoucherEntry\Models\VoucherEntry;
use App\Modules\TransactionModules\v1\VoucherEntry\Repositories\VoucherEntryRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class VoucherEntryService extends BaseService implements VoucherEntryServiceInterface
{
    public function __construct(VoucherEntryRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): ?VoucherEntry
    {
        /** @var VoucherEntry $entry */
        $entry = $this->repository->findOrFail($id);

        return $entry;
    }

    public function getByVoucherId(string $voucherId): Collection
    {
        return VoucherEntry::query()
            ->with(['account_ledger'])
            ->where('voucher_id', $voucherId)
            ->orderBy('entry_order')
            ->orderBy('created_at')
            ->get();
    }

    public function store(array $data): VoucherEntry
    {
        $voucher = Voucher::query()->findOrFail($data['voucher_id'] ?? '');
        $this->assertVoucherEditable($voucher);

        $data = $this->normalizeAmounts($data);
        $this->assertLineAmount($data);

        if (empty($data['entry_order'])) {
            $data['entry_order'] = $this->nextEntryOrder($voucher->id);
        }

        /** @var VoucherEntry $entry */
        $entry = $this->repository->create($data);

        return $entry;
    }

    public function update(array $data, string $id): VoucherEntry
    {
        $entry = $this->getById($id);

        $voucherId = $data['voucher_id'] ?? $entry->voucher_id;
        $voucher = Voucher::query()->findOrFail($voucherId);
        $this->assertVoucherEditable($voucher);

        if ((string) $entry->voucher_id !== (string) $voucher->id) {
            $original = Voucher::query()->find($entry->voucher_id);
            if ($original) {
                $this->assertVoucherEditable($original);
            }
        }

        $merged = $this->normalizeAmounts([
            'debit' => array_key_exists('debit', $data) ? $data['debit'] : $entry->debit,
            'credit' => array_key_exists('credit', $data) ? $data['credit'] : $entry->credit,
        ]);
        $this->assertLineAmount($merged);

        if (array_key_exists('debit', $data)) {
            $data['debit'] = $merged['debit'];
        }
        if (array_key_exists('credit', $data)) {
            $data['credit'] = $merged['credit'];
        }
        if (array_key_exists('entry_order', $data) && empty($data['entry_order'])) {
            unset($data['entry_order']);
        }

        /** @var VoucherEntry $updated */
        $updated = $this->repository->update($id, $data);

        return $updated;
    }

    public function delete(string $id): bool
    {
        $entry = $this->getById($id);

        $voucher = Voucher::query()->find($entry->voucher_id);
        if ($voucher) {
            $this->assertVoucherEditable($voucher);
        }

        DB::table('voucher_entry_purges')->insert([
            'id' => (string) Str::uuid7(),
            'voucher_id' => $entry->voucher_id,
            'voucher_entry_id' => $entry->id,
            'payload' => json_encode($entry->toArray()),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->repository->delete($id);
    }

    public function getVoucherBalance(string $voucherId): array
    {
        $entries = $this->getByVoucherId($voucherId);
        $debit = round((float) $entries->sum(fn (VoucherEntry $entry) => (float) $entry->debit), 2);
        $credit = round((float) $entries->sum(fn (VoucherEntry $entry) => (float) $entry->credit), 2);

        return [
            'voucherId' => $voucherId,
            'entryCount' => $entries->count(),
            'debitTotal' => $debit,
            'creditTotal' => $credit,
            'difference' => round($debit - $credit, 2),
            'balanced' => abs($debit - $credit) < 0.005,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function normalizeAmounts(array $data): array
    {
        foreach (['debit', 'credit'] as $field) {
            if (! array_key_exists($field, $data)) {
                continue;
            }

            $value = $data[$field];
            $data[$field] = ($value === null || $value === '') ? 0.0 : round((float) $value, 2);
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function assertLineAmount(array $data): void
    {
        $debit = round((float) ($data['debit'] ?? 0), 2);
        $credit = round((float) ($data['credit'] ?? 0), 2);

        if ($debit < 0 || $credit < 0) {
            throw ValidationException::withMessages([
                'debit' => 'Debit and credit amounts cannot be negative.',
            ]);
        }

        if ($debit <= 0 && $credit <= 0) {
            throw ValidationException::withMessages([
                'debit' => 'Enter either a debit or a credit amount greater than zero.',
            ]);
        }

        if ($debit > 0 && $credit > 0) {
            throw ValidationException::withMessages([
                'debit' => 'An entry line can have a debit or a credit amount, not both.',
            ]);
        }
    }

    private function assertVoucherEditable(Voucher $voucher): void
    {
        $status = strtolower((string) ($voucher->status ?? ''));

        if (! empty($voucher->locked) || $voucher->is_cancelled || $status === 'cancelled') {
            throw ValidationException::withMessages([
                'voucher_id' => 'Entries of a cancelled or locked voucher cannot be changed.',
            ]);
        }
    }

    private function nextEntryOrder(string $voucherId): int
    {
        return (int) (VoucherEntry::query()->where('voucher_id', $voucherId)->max('entry_order') ?? 0) + 1;
    }
}
