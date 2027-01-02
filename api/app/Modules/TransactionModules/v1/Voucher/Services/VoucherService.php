<?php

namespace App\Modules\TransactionModules\v1\Voucher\Services;

use App\Modules\BaseModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\BaseModules\v1\FiscalYear\Models\FiscalYear;
use App\Modules\BaseModules\v1\StockItem\Models\StockItem;
use App\Modules\BaseModules\v1\UserFiscalYear\Contracts\UserFiscalYearServiceInterface;
use App\Modules\BaseModules\v1\VoucherCategory\Models\VoucherCategory;
use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use App\Modules\TransactionModules\v1\Distribution\Services\CreditControlService;
use App\Modules\TransactionModules\v1\Distribution\Services\FulfillmentService;
use App\Modules\TransactionModules\v1\StockJournal\Contracts\StockJournalServiceInterface;
use App\Modules\TransactionModules\v1\StockJournal\Models\StockJournal;
use App\Modules\TransactionModules\v1\StockJournal\Requests\StockJournalRequest;
use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Models\StockJournalStorageUnitEntry;
use App\Modules\TransactionModules\v1\Taxation\Services\GstCalculatorService;
use App\Modules\TransactionModules\v1\Taxation\Services\TdsTcsService;
use App\Modules\TransactionModules\v1\Voucher\Contracts\VoucherServiceInterface;
use App\Modules\TransactionModules\v1\Voucher\Models\Voucher;
use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Contracts\VoucherDispatchDetailServiceInterface;
use App\Modules\TransactionModules\v1\VoucherDispatchDetail\Requests\VoucherDispatchDetailRequest;
use App\Modules\TransactionModules\v1\VoucherEntry\Contracts\VoucherEntryServiceInterface;
use App\Modules\TransactionModules\v1\VoucherEntry\Requests\VoucherEntryRequest;
use App\Modules\TransactionModules\v1\VoucherNo\Contracts\VoucherNoServiceInterface;
use App\Modules\TransactionModules\v1\VoucherParty\Contracts\VoucherPartyServiceInterface;
use App\Modules\TransactionModules\v1\VoucherParty\Requests\VoucherPartyRequest;
use App\Modules\TransactionModules\v1\VoucherReference\Contracts\VoucherReferenceServiceInterface;
use App\Modules\TransactionModules\v1\VoucherReference\Requests\VoucherReferenceRequest;
use App\Services\VoucherNumberService;
use App\Support\AuditContext;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class VoucherService implements VoucherServiceInterface
{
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
        'voucher_entries.account_ledger',
        'company',
        'fiscal_year',
    ];

    protected $userFiscalYearService;

    protected $voucherNoService;

    protected $stockJournalRequest;

    protected $stockJournalService;

    protected $voucherEntryService;

    protected $voucherDispatchDetailService;

    protected $voucherPartyService;

    public function __construct(
        UserFiscalYearServiceInterface $userFiscalYearService,
        VoucherNoServiceInterface $voucherNoService,
        StockJournalServiceInterface $stockJournalService,
        VoucherEntryServiceInterface $voucherEntryService,
        VoucherDispatchDetailServiceInterface $voucherDispatchDetailService,
        VoucherPartyServiceInterface $voucherPartyService
    ) {
        $this->userFiscalYearService = $userFiscalYearService;
        $this->voucherNoService = $voucherNoService;
        $this->stockJournalService = $stockJournalService;
        $this->voucherEntryService = $voucherEntryService;
        $this->voucherDispatchDetailService = $voucherDispatchDetailService;
        $this->voucherPartyService = $voucherPartyService;
    }

    public function getAll(): Collection
    {
        // return Voucher::with($this->resource)->get();
        // dd("here");
        $vouchers = Voucher::with($this->resource)->orderBy('created_at', 'desc')->get();

        // dd($vouchers);
        return $vouchers->map(fn (Voucher $voucher) => $this->attachLedgerInfo($voucher));
    }

    public function getByModule(string $module): Collection
    {
        $vouchers = Voucher::with($this->resource)
            ->where('module', $module)
            ->orderByDesc('created_at')
            ->get();

        return $vouchers->map(fn (Voucher $voucher) => $this->attachLedgerInfo($voucher));
    }

    public function getByVoucherType(string $voucherTypeId): Collection
    {
        $vouchers = Voucher::with($this->resource)
            ->where('voucher_type_id', $voucherTypeId)
            ->orderByDesc('created_at')
            ->get();

        return $vouchers->map(fn (Voucher $voucher) => $this->attachLedgerInfo($voucher));
    }

    public function getById(string $id): ?Voucher
    {
        // return Voucher::with($this->resource)->findOrFail($id);
        $extraResource = ['voucher_references.reference_voucher.voucher_dispatch_detail', 'referenced_by'];
        $this->resource = array_merge($this->resource, $extraResource);
        $voucher = Voucher::with($this->resource)->findOrFail($id);

        return $this->attachLedgerInfo($voucher);
    }

    public function store(array $data): Voucher
    {
        DB::beginTransaction();
        try {
            $voucherType = isset($data['voucher_type_id']) ? VoucherType::find($data['voucher_type_id']) : null;
            $data = $this->prepareStockDocumentData($data, $voucherType, true);
            $categoryId = $voucherType?->category_id ?: $voucherType?->voucher_category_id;
            $category = $categoryId ? VoucherCategory::find($categoryId) : null;
            $affectsAccounting = (bool) ($category?->affects_accounting ?? ($data['effects_account'] ?? true));
            $affectsInventory = (bool) ($category?->affects_inventory ?? ($data['effects_stock'] ?? false));

            if (! empty($data['skipInventoryPosting']) || ! empty($data['skip_inventory_posting'])) {
                unset($data['stock_journal']);
            }

            if (! $affectsAccounting) {
                unset($data['voucher_entries']);
            }

            $categoryCode = strtoupper((string) ($category?->code ?? ($data['voucher_category_code'] ?? '')));
            $partyLedgerId = $data['party_ledger_id']
                ?? $data['party_ledger']['ledger_id']
                ?? $data['party_ledger']['id']
                ?? $data['transaction_ledger']['party_ledger_id']
                ?? null;
            if (! $partyLedgerId && ! empty($data['voucher_entries']) && is_array($data['voucher_entries'])) {
                foreach ($data['voucher_entries'] as $entry) {
                    if (! empty($entry['account_ledger_id'])) {
                        $ledgerableType = (string) DB::table('account_ledgers')->where('id', $entry['account_ledger_id'])->value('ledgerable_type');
                        if (in_array($ledgerableType, AccountLedger::partyLedgerTypeValues(), true)) {
                            $partyLedgerId = $entry['account_ledger_id'];
                            break;
                        }
                    }
                }
            }

            if ($partyLedgerId && in_array($categoryCode, ['SALES_ORDER', 'DELIVERY_NOTE', 'SALES', 'SALES_INVOICE'], true)) {
                $voucherTotal = (float) ($data['total_amount'] ?? 0);
                if ($voucherTotal <= 0 && ! empty($data['voucher_entries']) && is_array($data['voucher_entries'])) {
                    foreach ($data['voucher_entries'] as $entry) {
                        $voucherTotal += (float) ($entry['debit'] ?? 0);
                    }
                }
                $auditCtx = $this->auditContext($data, $data['company_id'] ?? null);
                app(CreditControlService::class)->check(
                    $partyLedgerId,
                    (string) ($data['voucher_date'] ?? now()->toDateString()),
                    $voucherTotal,
                    (bool) ($data['overrideCreditLimit'] ?? $data['override_credit_limit'] ?? false),
                    $auditCtx,
                );
            }

            if ($affectsAccounting && isset($data['voucher_entries']) && is_array($data['voucher_entries'])) {
                if (count($data['voucher_entries']) < 2) {
                    throw new \RuntimeException('Voucher must have at least two accounting entries.');
                }
                $debit = 0.0;
                $credit = 0.0;
                foreach ($data['voucher_entries'] as $entry) {
                    $amount = (float) ($entry['amount'] ?? (($entry['debit'] ?? 0) + ($entry['credit'] ?? 0)));
                    $type = $entry['entry_type'] ?? ($entry['debit'] ?? 0) > 0 ? 'Dr' : 'Cr';
                    if ($type === 'Dr') {
                        $debit += $amount;
                    } else {
                        $credit += $amount;
                    }
                }
                if (abs($debit - $credit) > 0.0001) {
                    throw new \RuntimeException('Debit and credit totals must match.');
                }
            }

            if (isset($data['stock_journal']) && ! empty($data['stock_journal'])) {
                $stock_journal = $data['stock_journal'];
                $rules = (new StockJournalRequest)->rules();
                $validatedStockJournal = Validator::make($stock_journal, $rules)->validate();
                if (! empty($validatedStockJournal)) {

                    $stockJournal = $this->stockJournalService->store($validatedStockJournal);
                    // dd("VoucherLevel", $stockJournal);
                    $data['stock_journal_id'] = $stockJournal->id ?? null;
                }
            }

            if (! isset($data['voucher_no']) || empty($data['voucher_no']) || $data['voucher_no'] === 'new') {
                $method = $voucherType?->numbering_method ?? 'AUTOMATIC';
                if ($method === 'AUTOMATIC') {
                    $data['voucher_no'] = app(VoucherNumberService::class)->consumeNextNumber(DB::connection(), [
                        'voucher_type_id' => $data['voucher_type_id'] ?? null,
                        'voucher_date' => $data['voucher_date'] ?? now()->toDateString(),
                        'branch_id' => $data['branch_id'] ?? null,
                    ]);
                } else {
                    $userFiscalYear = $this->userFiscalYearService->getByUserId(auth()->user()->id);
                    $voucher_type_id = $data['voucher_type_id'];
                    $company_id = $data['company_id'] ?? $userFiscalYear->fiscal_year->company_id;
                    $fiscal_year_id = $data['fiscal_year_id'] ?? $userFiscalYear->fiscal_year->id;
                    $branch_id = $data['branch_id'] ?? null;

                    $voucher_no = $this->voucherNoService->getVoucherNo($voucher_type_id, $company_id, $fiscal_year_id, $branch_id);
                    $data['voucher_no'] = $voucher_no;
                }
            }

            // dd($data);

            $SANITIZED_DATA = [];
            // foreach ($data as $key => $value) {
            //     if (in_array($key, Voucher::getFillable(), true)) {
            //         $SANITIZED_DATA[$key] = $value;
            //     }
            // }
            // $voucher = Voucher::create($SANITIZED_DATA);

            // Avhisek Shaw Approach Start
            $voucherModel = new Voucher;

            foreach ($data as $key => $value) {
                if (in_array($key, $voucherModel->getFillable(), true)) {
                    $SANITIZED_DATA[$key] = $value;
                }
            }

            $voucher = Voucher::create($SANITIZED_DATA);

            // Avhisek Shaw Approach End
            // dd($data['voucher_entries']);

            if (! empty($data['voucher_entries'])) {
                foreach ($data['voucher_entries'] as $key => $voucher_entry) {
                    $voucher_entry['voucher_id'] = $voucher->id;
                    $rules = (new VoucherEntryRequest)->rules();
                    $validatedVoucherEntry = Validator::make($voucher_entry, $rules)->validate();
                    $data['voucher_entries'][$key] = $this->voucherEntryService->store($validatedVoucherEntry);
                }
            }
            if (! empty($data['voucher_dispatch_detail'])) {
                $data['voucher_dispatch_detail']['voucher_id'] = $voucher->id;
                $rules = (new VoucherDispatchDetailRequest)->rules();
                $validatedDispatchDetail = Validator::make($data['voucher_dispatch_detail'], $rules)->validate();
                $this->voucherDispatchDetailService->store($validatedDispatchDetail);
                // $voucher->voucher_dispatch_detail()->create($data['voucher_dispatch_detail']);
            }
            if (! empty($data['party'])) {
                $data['party']['voucher_id'] = $voucher->id;
                $rules = (new VoucherPartyRequest)->rules();
                $validatedParty = Validator::make($data['party'], $rules)->validate();
                // dump($validatedParty);
                $this->voucherPartyService->store($validatedParty);
                // $voucher->party()->create($validatedParty);
            }
            if (! empty($data['voucher_reference'])) {

                $data['voucher_reference']['voucher_id'] = $voucher->id;
                $rules = (new VoucherReferenceRequest)->rules();
                $validatedVoucherReference = Validator::make($data['voucher_reference'], $rules)->validate();
                $data['voucher_reference'] = app(VoucherReferenceServiceInterface::class)
                    ->store($validatedVoucherReference);

            }

            $auditCtx = $this->auditContext($data, $voucher->company_id);

            if (isset($data['tax_calculation']) || isset($data['taxCalculation']) || isset($data['gst']) || isset($data['voucher_tax_lines'])) {
                app(GstCalculatorService::class)->applyToVoucher($voucher, $data, $auditCtx);
            }

            if (isset($data['tds']) || isset($data['tcs']) || isset($data['tds_tcs'])) {
                app(TdsTcsService::class)->applyToVoucher($voucher, $data, $auditCtx);
            }

            if (! empty($data['source_voucher_id']) && ! empty($data['fulfilled_items'])) {
                app(FulfillmentService::class)->recordFulfillment(
                    (string) $data['source_voucher_id'],
                    (string) $voucher->id,
                    $data['fulfilled_items'],
                    (string) ($data['source_reference_type'] ?? 'SALES_ORDER'),
                );
            }

            // dd($voucher);
            DB::commit();

            return $voucher;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Normalize stock document payloads (Delivery Note, Receipt Note, Opening
     * Stock, Conversion Journal) and enforce their stock movement rules.
     */
    protected function prepareStockDocumentData(array $data, ?VoucherType $voucherType, bool $isStore, ?string $voucherId = null): array
    {
        $code = strtoupper((string) ($voucherType?->code ?? ''));

        $config = match ($code) {
            'DLNT' => ['module' => 'delivery_note', 'journal_type' => 'out', 'direction' => 'out'],
            'RCNT' => ['module' => 'receipt_note', 'journal_type' => 'in', 'direction' => 'in'],
            'OPNSK' => ['module' => 'opening_stock', 'journal_type' => 'OPNSK', 'direction' => 'in'],
            'CONV' => ['module' => 'conversion_journal', 'journal_type' => 'conv', 'direction' => null],
            'TRNS' => ['module' => 'transfer_voucher', 'journal_type' => 'transfer', 'direction' => null],
            default => null,
        };

        if ($config === null) {
            return $data;
        }

        if (empty($data['module'])) {
            $data['module'] = $config['module'];
        }

        if ($code === 'OPNSK') {
            $fiscalYearId = $data['fiscal_year_id'] ?? null;
            $fiscalYear = $fiscalYearId ? FiscalYear::find($fiscalYearId) : null;

            if ($fiscalYear && $fiscalYear->start_date) {
                $data['voucher_date'] = $fiscalYear->start_date->toDateString();
            }

            if ($isStore) {
                $query = Voucher::query()->where('voucher_type_id', $voucherType->id);
                if ($fiscalYearId) {
                    $query->where('fiscal_year_id', $fiscalYearId);
                }
                if ($query->exists()) {
                    throw ValidationException::withMessages([
                        'voucher_type_id' => 'Opening stock already exists for this fiscal year. Only one opening stock voucher is allowed per fiscal year.',
                    ]);
                }
            } elseif ($voucherId) {
                $query = Voucher::query()
                    ->where('voucher_type_id', $voucherType->id)
                    ->where('id', '!=', $voucherId);
                if (! empty($data['fiscal_year_id'])) {
                    $query->where('fiscal_year_id', $data['fiscal_year_id']);
                }
                if ($query->exists()) {
                    throw ValidationException::withMessages([
                        'voucher_type_id' => 'Opening stock already exists for this fiscal year. Only one opening stock voucher is allowed per fiscal year.',
                    ]);
                }
            }
        }

        if (! isset($data['stock_journal']) || ! is_array($data['stock_journal']) || empty($data['stock_journal'])) {
            throw ValidationException::withMessages([
                'stock_journal' => 'Stock details are required for this voucher type.',
            ]);
        }

        $journal = $data['stock_journal'];
        $journal['type'] = $config['journal_type'];
        if (empty($journal['journal_date'])) {
            $journal['journal_date'] = $data['voucher_date'] ?? now()->toDateString();
        }
        if ($code === 'OPNSK' && ! empty($data['voucher_date'])) {
            $journal['journal_date'] = $data['voucher_date'];
        }
        if (empty($journal['remarks'])) {
            $journal['remarks'] = $data['remarks'] ?? ($voucherType?->name ?? 'Stock document');
        }

        $entries = $journal['stock_journal_entries'] ?? $journal['stockJournalEntries'] ?? [];
        if (! is_array($entries) || count($entries) === 0) {
            throw ValidationException::withMessages([
                'stock_journal.stock_journal_entries' => 'At least one stock item entry is required.',
            ]);
        }

        $inCount = 0;
        $outCount = 0;
        $normalizedEntries = [];

        foreach (array_values($entries) as $index => $entry) {
            if (! is_array($entry)) {
                continue;
            }

            $movement = $config['direction'] ?? strtolower((string) ($entry['movement_type'] ?? ''));
            if (! in_array($movement, ['in', 'out'], true)) {
                throw ValidationException::withMessages([
                    'stock_journal.stock_journal_entries' => 'Each stock entry needs a valid movement type (in or out).',
                ]);
            }
            $movement === 'in' ? $inCount++ : $outCount++;

            $actualQty = (float) ($entry['actual_quantity'] ?? 0);
            $billingQty = (float) ($entry['billing_quantity'] ?? 0);
            if ($actualQty <= 0) {
                throw ValidationException::withMessages([
                    'stock_journal.stock_journal_entries' => 'Stock entry #'.($index + 1).' must have a quantity greater than zero.',
                ]);
            }
            if ($billingQty <= 0) {
                $billingQty = $actualQty;
            }

            $rate = (float) ($entry['rate'] ?? 0);
            $discount = (float) ($entry['discount'] ?? 0);
            $amount = isset($entry['amount']) && $entry['amount'] !== null && $entry['amount'] !== ''
                ? (float) $entry['amount']
                : max(0, ($billingQty * $rate) - $discount);

            $entry['entry_order'] = $entry['entry_order'] ?? ($index + 1);
            $entry['movement_type'] = $movement;
            $entry['actual_quantity'] = $actualQty;
            $entry['billing_quantity'] = $billingQty;
            $entry['rate'] = $rate;
            $entry['discount'] = $discount;
            $entry['amount'] = $amount;
            $entry['item_cost'] = (float) ($entry['item_cost'] ?? 0);

            $storageEntries = $entry['stock_journal_storage_unit_entries']
                ?? $entry['stockJournalStorageUnitEntries']
                ?? [];
            $storageEntries = is_array($storageEntries) ? array_values(array_filter($storageEntries, 'is_array')) : [];

            if (empty($entry['storage_unit_id']) && ! empty($storageEntries[0]['storage_unit_id'])) {
                $entry['storage_unit_id'] = $storageEntries[0]['storage_unit_id'];
            }
            if (empty($entry['storage_unit_id']) && ! empty($entry['stock_item_id'])) {
                $entry['storage_unit_id'] = StockItem::where('id', $entry['stock_item_id'])->value('storage_unit_id');
            }

            if (empty($storageEntries)) {
                if (empty($entry['storage_unit_id'])) {
                    throw ValidationException::withMessages([
                        'stock_journal.stock_journal_entries' => 'Stock entry #'.($index + 1).' needs a storage location.',
                    ]);
                }
                $storageEntries = [[
                    'storage_unit_id' => $entry['storage_unit_id'],
                    'actual_quantity' => $actualQty,
                    'billing_quantity' => $billingQty,
                    'rate' => $rate,
                    'discount_percentage' => (float) ($entry['discount_percentage'] ?? 0),
                    'discount' => $discount,
                    'amount' => $amount,
                    'movement_type' => $movement,
                ]];
            }

            $normalizedStorage = [];
            $storageQty = 0.0;
            foreach (array_values($storageEntries) as $uIndex => $unitEntry) {
                $unitQty = (float) ($unitEntry['actual_quantity'] ?? 0);
                if ($unitQty <= 0 || empty($unitEntry['storage_unit_id'])) {
                    throw ValidationException::withMessages([
                        'stock_journal.stock_journal_entries' => 'Each storage location row needs a location and a quantity greater than zero.',
                    ]);
                }
                $storageQty += $unitQty;
                $unitBillingQty = (float) ($unitEntry['billing_quantity'] ?? 0);
                if ($unitBillingQty <= 0) {
                    $unitBillingQty = $unitQty;
                }
                $unitRate = (float) ($unitEntry['rate'] ?? $rate);
                $unitDiscount = (float) ($unitEntry['discount'] ?? 0);
                $unitAmount = isset($unitEntry['amount']) && $unitEntry['amount'] !== null && $unitEntry['amount'] !== ''
                    ? (float) $unitEntry['amount']
                    : max(0, ($unitBillingQty * $unitRate) - $unitDiscount);

                $unitEntry['entry_order'] = $uIndex + 1;
                $unitEntry['storage_unit_id'] = $unitEntry['storage_unit_id'];
                $unitEntry['actual_quantity'] = $unitQty;
                $unitEntry['billing_quantity'] = $unitBillingQty;
                $unitEntry['rate'] = $unitRate;
                $unitEntry['discount_percentage'] = (float) ($unitEntry['discount_percentage'] ?? 0);
                $unitEntry['discount'] = $unitDiscount;
                $unitEntry['amount'] = $unitAmount;
                $unitEntry['movement_type'] = $movement;
                $normalizedStorage[] = $unitEntry;
            }

            if (abs($storageQty - $actualQty) > 0.0001) {
                throw ValidationException::withMessages([
                    'stock_journal.stock_journal_entries' => 'Storage location quantities must equal the item quantity for entry #'.($index + 1).'.',
                ]);
            }

            $entry['stock_journal_storage_unit_entries'] = $normalizedStorage;
            unset($entry['stockJournalStorageUnitEntries']);
            $normalizedEntries[] = $entry;
        }

        if ($code === 'CONV' && ($inCount === 0 || $outCount === 0)) {
            throw ValidationException::withMessages([
                'stock_journal.stock_journal_entries' => 'A Conversion Journal needs at least one inward and one outward stock entry.',
            ]);
        }

        $journal['stock_journal_entries'] = $normalizedEntries;
        $data['stock_journal'] = $journal;

        return $data;
    }

    public function getOpeningStockVoucherType(): array
    {
        $type = VoucherType::query()->where('code', 'OPNSK')->first();

        return $type ? ['id' => $type->id, 'code' => $type->code, 'name' => $type->name] : [];
    }

    public function getOpeningStockStatus(): array
    {
        $userFiscalYear = $this->userFiscalYearService->getByUserId(auth()->id());
        $fiscalYear = $userFiscalYear?->fiscal_year;
        $type = VoucherType::query()->where('code', 'OPNSK')->first();
        $existing = $fiscalYear && $type
            ? Voucher::query()->where('voucher_type_id', $type->id)->where('fiscal_year_id', $fiscalYear->id)->first()
            : null;

        return [
            'has_existing_opening' => (bool) $existing,
            'opening_voucher_id' => $existing?->id,
            'voucher_no' => $existing?->voucher_no,
            'voucher_type' => $this->getOpeningStockVoucherType(),
            'fiscal_year' => $fiscalYear ? [
                'id' => $fiscalYear->id,
                'name' => $fiscalYear->name,
                'start_date' => optional($fiscalYear->start_date)->toDateString(),
                'end_date' => optional($fiscalYear->end_date)->toDateString(),
            ] : null,
        ];
    }

    public function getPreviousYearClosingStock(): array
    {
        $userFiscalYear = $this->userFiscalYearService->getByUserId(auth()->id());
        $fiscalYear = $userFiscalYear?->fiscal_year;
        if (! $fiscalYear || ! $fiscalYear->start_date) {
            return ['previous_fiscal_year' => null, 'source' => null, 'items' => []];
        }

        $previous = FiscalYear::query()
            ->where('end_date', '<', $fiscalYear->start_date->toDateString())
            ->orderByDesc('end_date')
            ->first();

        if (! $previous) {
            return ['previous_fiscal_year' => null, 'source' => null, 'items' => []];
        }

        $entries = StockJournalStorageUnitEntry::query()
            ->with(['stock_journal_entry.stock_item', 'stock_journal_entry.stock_journal.voucher', 'storage_unit'])
            ->whereHas('stock_journal_entry.stock_journal.voucher', fn ($q) => $q->where('fiscal_year_id', $previous->id))
            ->get();

        $grouped = [];
        foreach ($entries as $entry) {
            $journalEntry = $entry->stock_journal_entry;
            $item = $journalEntry?->stock_item;
            if (! $item) {
                continue;
            }
            $key = $item->id.'|'.$entry->storage_unit_id.'|'.($entry->batch_no ?? '');
            if (! isset($grouped[$key])) {
                $grouped[$key] = [
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'storage_unit_id' => $entry->storage_unit_id,
                    'storage_unit_name' => $entry->storage_unit?->name,
                    'batch_no' => $entry->batch_no,
                    'mfg_date' => optional($entry->mfg_date)->toDateString(),
                    'expiry_date' => optional($entry->expiry_date)->toDateString(),
                    'quantity' => 0.0,
                    'rate' => (float) ($entry->rate ?? $item->standard_cost ?? 0),
                ];
            }
            $qty = (float) $entry->actual_quantity;
            $grouped[$key]['quantity'] += $entry->movement_type?->value === 'in' ? $qty : -$qty;
        }

        return [
            'previous_fiscal_year' => [
                'id' => $previous->id,
                'name' => $previous->name,
                'is_closed' => $previous->status !== 'active',
            ],
            'source' => 'running',
            'items' => array_values(array_filter($grouped, fn ($row) => $row['quantity'] > 0)),
        ];
    }

    public function stockMovements(array $filters = []): \Illuminate\Support\Collection
    {
        return StockJournalStorageUnitEntry::query()
            ->with([
                'storage_unit',
                'stock_journal_entry.stock_item',
                'stock_journal_entry.stock_journal.voucher.voucher_type',
            ])
            ->when($filters['voucher_type_id'] ?? null, fn ($q, $typeId) => $q->whereHas(
                'stock_journal_entry.stock_journal.voucher',
                fn ($v) => $v->where('voucher_type_id', $typeId),
            ))
            ->when($filters['voucher_code'] ?? null, fn ($q, $code) => $q->whereHas(
                'stock_journal_entry.stock_journal.voucher.voucher_type',
                fn ($v) => $v->whereRaw('UPPER(code) = ?', [strtoupper((string) $code)]),
            ))
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->whereHas(
                'stock_journal_entry.stock_journal.voucher',
                fn ($v) => $v->whereDate('voucher_date', '>=', $from),
            ))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->whereHas(
                'stock_journal_entry.stock_journal.voucher',
                fn ($v) => $v->whereDate('voucher_date', '<=', $to),
            ))
            ->when($filters['stock_item_id'] ?? null, fn ($q, $itemId) => $q->whereHas(
                'stock_journal_entry',
                fn ($e) => $e->where('stock_item_id', $itemId),
            ))
            ->orderByDesc('created_at')
            ->limit((int) ($filters['limit'] ?? 500))
            ->get()
            ->map(function ($entry) {
                $journalEntry = $entry->stock_journal_entry;
                $journal = $journalEntry?->stock_journal;
                $voucher = $journal?->voucher;

                return [
                    'id' => $entry->id,
                    'voucherId' => $voucher?->id,
                    'voucherNo' => $voucher?->voucher_no,
                    'voucherDate' => optional($voucher?->voucher_date)->toDateString(),
                    'voucherTypeCode' => $voucher?->voucher_type?->code,
                    'voucherTypeName' => $voucher?->voucher_type?->name,
                    'journalNo' => $journal?->journal_no,
                    'journalType' => $journal?->type,
                    'movementType' => $entry->movement_type?->value,
                    'stockItemId' => $journalEntry?->stock_item_id,
                    'itemName' => $journalEntry?->stock_item?->name,
                    'storageUnitId' => $entry->storage_unit_id,
                    'storageUnitName' => $entry->storage_unit?->name,
                    'batchNo' => $entry->batch_no,
                    'actualQuantity' => (float) $entry->actual_quantity,
                    'rate' => (float) $entry->rate,
                    'amount' => (float) $entry->amount,
                    'remarks' => $entry->remarks ?? $voucher?->remarks,
                ];
            })
            ->values();
    }

    protected function auditContext(array $data, ?string $companyId): AuditContext
    {
        $userId = auth()->id() ?? auth('tenant')->id() ?? ($data['user_id'] ?? null) ?? 'system';
        $user = auth()->user() ?? auth('tenant')->user();

        return new AuditContext(
            (string) $userId,
            $companyId ? (string) $companyId : null,
            request()?->ip(),
            request()?->userAgent(),
            in_array(strtolower((string) ($user?->role ?? '')), ['admin', 'super_admin', 'platform_admin', 'owner', 'developer'], true),
        );
    }

    protected function generateJournalNo(): string
    {
        // Implement your logic to generate a unique journal number
        $latestJournal = StockJournal::orderBy('id', 'desc')->first();
        $nextNumber = $latestJournal ? intval(substr($latestJournal->journal_no, -5)) + 1 : 1;

        return 'JRN-'.str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }

    public function update(array $data, string $id): Voucher
    {
        DB::beginTransaction();
        try {
            $voucher = Voucher::findOrFail($id);

            $voucherType = isset($data['voucher_type_id'])
                ? VoucherType::find($data['voucher_type_id'])
                : $voucher->voucher_type;
            $data = $this->prepareStockDocumentData($data, $voucherType, false, (string) $voucher->id);

            $categoryId = $voucherType?->category_id ?: $voucherType?->voucher_category_id;
            $category = $categoryId ? VoucherCategory::find($categoryId) : null;
            $affectsAccounting = (bool) ($category?->affects_accounting ?? true);

            if ($voucher->locked) {
                throw new \Exception('This voucher is locked and cannot be updated.');
            }

            if (isset($data['stock_journal']) && ! empty($data['stock_journal'])) {

                if ($voucher->stock_journal_id) {

                    if (isset($data['stock_journal']['id']) && $data['stock_journal']['id'] == $voucher->stock_journal_id) {

                        $this->stockJournalService->update($data['stock_journal'], $data['stock_journal']['id']);

                    } else {
                        throw new \Exception(
                            'Stock Journal is already assigned to this voucher. Cannot assign a different stock journal.'
                        );
                    }

                } else {
                    $stock_journal = $data['stock_journal'];
                    $rules = (new StockJournalRequest)->rules();
                    $validatedStockJournal = Validator::make($stock_journal, $rules)->validate();
                    if (! empty($validatedStockJournal)) {

                        $stockJournal = $this->stockJournalService->store($validatedStockJournal);
                        // dd("VoucherLevel", $stockJournal);
                        $data['stock_journal_id'] = $stockJournal->id ?? null;
                    }
                }

                unset($data['stock_journal']);
            }

            if (! isset($data['voucher_no']) || empty($data['voucher_no']) || $data['voucher_no'] === 'new') {
                $voucherType = isset($data['voucher_type_id']) ? VoucherType::find($data['voucher_type_id']) : null;
                $method = $voucherType?->numbering_method ?? 'AUTOMATIC';
                if ($method === 'AUTOMATIC') {
                    $data['voucher_no'] = app(VoucherNumberService::class)->consumeNextNumber(DB::connection(), [
                        'voucher_type_id' => $data['voucher_type_id'] ?? null,
                        'voucher_date' => $data['voucher_date'] ?? now()->toDateString(),
                        'branch_id' => $data['branch_id'] ?? null,
                    ]);
                } else {
                    $voucher_type_id = $data['voucher_type_id'];
                    $company_id = $data['company_id'] ?? 1;
                    $fiscal_year_id = $data['fiscal_year_id'] ?? 1;
                    $branch_id = $data['branch_id'] ?? null;

                    $voucher_no = $this->voucherNoService->getVoucherNo($voucher_type_id, $company_id, $fiscal_year_id, $branch_id);
                    $data['voucher_no'] = $voucher_no;
                }
            }

            // Sanitize data before update
            $SANITIZED_DATA = [];
            foreach ($data as $key => $value) {
                if (in_array($key, $voucher->getFillable(), true)) {
                    $SANITIZED_DATA[$key] = $value;
                }
            }
            $voucher->fill($SANITIZED_DATA);
            // call Update if and only any value differs
            if ($voucher->isDirty()) {
                $voucher->update($SANITIZED_DATA);
            }
            // dd($voucher->toArray());
            // $voucher = Voucher::update($data);

            // dd($data['voucher_entries']);

            if (! empty($data['voucher_entries'])) {
                foreach ($data['voucher_entries'] as $key => $voucher_entry) {
                    $voucher_entry['voucher_id'] = $voucher->id;
                    $rules = (new VoucherEntryRequest)->rules();
                    $validatedVoucherEntry = Validator::make($voucher_entry, $rules)->validate();
                    if ($voucher_entry['id'] ?? false) {
                        // Update existing voucher entry
                        // check is_deleted flag
                        if (isset($validatedVoucherEntry['is_deleted']) && $validatedVoucherEntry['is_deleted']) {
                            $this->voucherEntryService->delete($voucher_entry['id']);

                            continue;
                        } else {
                            // unset($validatedVoucherEntry['is_deleted']); //remove is_deleted flag before update
                            $this->voucherEntryService->update($validatedVoucherEntry, $voucher_entry['id']);
                        }
                    } else {
                        // Create new voucher entry
                        $data['voucher_entries'][$key] = $this->voucherEntryService->store($validatedVoucherEntry);
                    }
                }

                if ($affectsAccounting) {
                    $balance = $this->voucherEntryService->getVoucherBalance((string) $voucher->id);
                    if ($balance['entryCount'] < 2) {
                        throw new \RuntimeException('Voucher must have at least two accounting entries.');
                    }
                    if (! $balance['balanced']) {
                        throw new \RuntimeException('Debit and credit totals must match.');
                    }
                }
            }
            if (! empty($data['voucher_dispatch_detail'])) {
                $data['voucher_dispatch_detail']['voucher_id'] = $voucher->id;
                $rules = (new VoucherDispatchDetailRequest)->rules();
                $validatedDispatchDetail = Validator::make($data['voucher_dispatch_detail'], $rules)->validate();
                if ($data['voucher_dispatch_detail']['id'] ?? false) {
                    // Update existing voucher dispatch detail
                    $this->voucherDispatchDetailService->update($validatedDispatchDetail, $data['voucher_dispatch_detail']['id']);
                } else {
                    // Create new voucher dispatch detail
                    $data['voucher_dispatch_detail'] = $this->voucherDispatchDetailService->store($validatedDispatchDetail);
                }
                // $voucher->voucher_dispatch_detail()->create($data['voucher_dispatch_detail']);
            }
            if (! empty($data['party'])) {
                $data['party']['voucher_id'] = $voucher->id;
                $rules = (new VoucherPartyRequest)->rules();
                $validatedParty = Validator::make($data['party'], $rules)->validate();
                // dump($validatedParty);
                if ($data['party']['id'] ?? false) {

                    // Update existing voucher party
                    $this->voucherPartyService->update($validatedParty, $data['party']['id']);
                } else {
                    // Create new voucher party
                    $this->voucherPartyService->store($validatedParty);
                }

                // $voucher->party()->create($validatedParty);
            }
            if (! empty($data['voucher_reference'])) {

                $data['voucher_reference']['voucher_id'] = $voucher->id;
                $rules = (new VoucherReferenceRequest)->rules();
                $validatedVoucherReference = Validator::make($data['voucher_reference'], $rules)->validate();
                $data['voucher_reference'] = app(VoucherReferenceServiceInterface::class)
                    ->store($validatedVoucherReference);

            }

            // dd($voucher);
            DB::commit();

            return $voucher->fresh();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

    }

    public function delete(string $id): bool
    {
        $record = Voucher::findOrFail($id);

        return $record->delete();
    }

    public function attachLedgerInfo(Voucher $voucher): Voucher
    {
        // dd($voucher);
        // Detect party ledger (Customer / Supplier)
        // dd($voucher->voucher_entries->first());
        $partyEntry = $voucher->voucher_entries
            ->first(fn ($entry) => (bool) ($entry->account_ledger?->isPartyLedger()));
        // dd($partyEntry);
        // Detect transaction ledger using account_group_id
        $purchaseGroupId = 40001; // Purchase group ID
        $salesGroupId = 50001;    // Sales group ID
        $stockGroupId = 10009;    // Stock group ID

        $transactionEntry = $voucher->voucher_entries
            ->first(fn ($entry) => in_array($entry->account_ledger->account_group_id, [$purchaseGroupId, $salesGroupId, $stockGroupId]));

        // Calculate current balance for party ledger
        $partyCurrentBalance = $partyEntry?->account_ledger
            ? $partyEntry->account_ledger->voucher_entries()->sum('debit') - $partyEntry->account_ledger->voucher_entries()->sum('credit')
            : 0;
        // dd($partyCurrentBalance);
        // Calculate current balance for transaction ledger
        $transactionCurrentBalance = $transactionEntry?->account_ledger
            ? $transactionEntry->account_ledger->voucher_entries()->sum('debit') -
            $transactionEntry->account_ledger->voucher_entries()->sum('credit')
            : 0;
        // dd($transactionEntry->account_ledger->voucher_entries()->sum('credit'));
        // Attach full ledger objects with current balance

        $voucher->setRelation(
            'party_ledger',
            $partyEntry?->account_ledger
            ? array_merge(
                $partyEntry->account_ledger->only(['id', 'name', 'code', 'ledgerable_type', 'ledgerable_id']),
                ['current_balance' => $partyCurrentBalance]
            )
            : null
        );

        $voucher->setRelation(
            'transaction_ledger',
            $transactionEntry?->account_ledger
            ? array_merge(
                $transactionEntry->account_ledger->only(['id', 'name', 'code', 'account_group_id']),
                ['current_balance' => $transactionCurrentBalance]
            )
            : null
        );
        // $voucher->transaction_ledger['current_balance'] = $transactionCurrentBalance;
        // dd($voucher);
        // Attach voucher amount (total debit or credit)
        $voucher->amount = $voucher->voucher_entries->sum(fn ($entry) => $entry->debit ?: $entry->credit ?: 0);

        return $voucher;
    }
}
