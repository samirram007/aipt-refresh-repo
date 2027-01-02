<?php

namespace App\Modules\TransactionModules\v1\Taxation\Services;

use App\Modules\BaseModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\BaseModules\v1\StockItem\Models\StockItem;
use App\Modules\TransactionModules\v1\Taxation\Contracts\TaxationServiceInterface;
use App\Modules\TransactionModules\v1\Taxation\Models\CompanyTaxRegistration;
use App\Modules\TransactionModules\v1\Taxation\Models\GstTaxSlab;
use App\Modules\TransactionModules\v1\Taxation\Models\PartyTaxProfile;
use App\Modules\TransactionModules\v1\Taxation\Models\TaxHsnSacMaster;
use App\Modules\TransactionModules\v1\Taxation\Models\TaxLedgerMapping;
use App\Modules\TransactionModules\v1\Taxation\Models\VoucherTaxLine;
use App\Modules\TransactionModules\v1\Voucher\Models\Voucher;
use App\Modules\TransactionModules\v1\VoucherEntry\Models\VoucherEntry;
use App\Services\AuditLogger;
use App\Support\AuditContext;
use Illuminate\Support\Facades\DB;

class GstCalculatorService implements TaxationServiceInterface
{
    public function calculate(array $input): array
    {
        $companyId = $input['companyId'] ?? $input['company_id'] ?? null;
        $branchId = $input['branchId'] ?? $input['branch_id'] ?? null;
        $voucherDate = (string) ($input['voucherDate'] ?? $input['voucher_date'] ?? now()->toDateString());
        $categoryCode = strtoupper((string) ($input['voucherCategoryCode'] ?? $input['voucher_category_code'] ?? 'SALES'));
        $partyLedgerId = $input['partyLedgerId'] ?? $input['party_ledger_id'] ?? null;

        $registration = $this->resolveRegistration($companyId, $branchId, $voucherDate);
        $supplierState = $registration?->state_code ?: ($registration?->gstin ? substr($registration->gstin, 0, 2) : null);
        $registrationType = strtoupper((string) ($registration?->registration_type ?? 'REGULAR'));

        $profile = $partyLedgerId ? PartyTaxProfile::query()->where('account_ledger_id', $partyLedgerId)->first() : null;
        $partyGstType = strtoupper((string) ($profile?->gst_registration_type ?? 'UNREGISTERED'));
        $partyState = $profile?->state_code ?: ($profile?->gstin ? substr($profile->gstin, 0, 2) : null);

        $posState = $input['placeOfSupplyStateCode'] ?? $input['place_of_supply_state_code'] ?? $partyState ?? $supplierState;
        $isInterState = ($posState !== null && $supplierState !== null && $posState !== $supplierState)
            || in_array($partyGstType, ['SEZ', 'OVERSEAS', 'DEEMED_EXPORT'], true);

        $linesOut = [];
        $totals = ['taxableValue' => 0.0, 'igst' => 0.0, 'cgst' => 0.0, 'sgst' => 0.0, 'cess' => 0.0, 'grandTotal' => 0.0];
        $rcm = ['igst' => 0.0, 'cgst' => 0.0, 'sgst' => 0.0, 'cess' => 0.0, 'total' => 0.0];

        foreach (($input['lines'] ?? []) as $line) {
            $stockItemId = $line['stockItemId'] ?? $line['stock_item_id'] ?? null;
            $stockGroupId = $line['stockGroupId'] ?? $line['stock_group_id'] ?? null;
            $accountLedgerId = $line['accountLedgerId'] ?? $line['account_ledger_id'] ?? null;
            $hsnCode = (string) ($line['hsnCode'] ?? $line['hsn_sac_code'] ?? '');
            $taxableAmount = round((float) ($line['taxableAmount'] ?? $line['taxable_amount'] ?? $line['amount'] ?? 0), 2);
            $quantity = (float) ($line['quantity'] ?? 0);
            $unitPrice = isset($line['unitPrice']) ? (float) $line['unitPrice'] : ($quantity > 0 ? $taxableAmount / $quantity : $taxableAmount);

            $item = $stockItemId ? StockItem::query()->find($stockItemId) : null;
            if ($item) {
                $stockGroupId = $stockGroupId ?: $item->stock_group_id;
                if ($hsnCode === '' && $item->hsn_sac_code) {
                    $hsnCode = trim((string) $item->hsn_sac_code);
                }
            }

            $forcesOverride = (bool) ($line['override'] ?? false)
                || (isset($line['taxabilityType']) && trim((string) $line['taxabilityType']) !== '');

            if ($forcesOverride) {
                $taxability = strtoupper((string) ($line['taxabilityType'] ?? 'TAXABLE'));
                $isRcm = (bool) ($line['isReverseCharge'] ?? false);
                $igstRate = (float) ($line['igstRate'] ?? 0);
                $cgstRate = (float) ($line['cgstRate'] ?? 0);
                $sgstRate = (float) ($line['sgstRate'] ?? 0);
                $cessRate = (float) ($line['cessRate'] ?? 0);
                $cessFlat = (float) ($line['cessFlatPerUnit'] ?? 0);
                $taxSource = 'OVERRIDE';
                $slabId = null;
            } else {
                $resolved = $this->resolveSlabWithSource($companyId, $voucherDate, $stockItemId, $stockGroupId, $accountLedgerId, $hsnCode, $unitPrice);
                $slab = $resolved['slab'];
                $taxSource = $resolved['source'];
                $slabId = $slab?->id;

                if ($slab) {
                    $taxability = strtoupper((string) $slab->taxability_type);
                    $isRcm = (bool) $slab->is_reverse_charge;
                    $igstRate = (float) $slab->igst_rate;
                    $cgstRate = (float) $slab->cgst_rate;
                    $sgstRate = (float) $slab->sgst_rate;
                    $cessRate = (float) $slab->cess_rate;
                    $cessFlat = (float) $slab->cess_flat_per_unit;
                } elseif ($item && $item->is_gst_applicable === false) {
                    $taxability = 'NON_GST';
                    $isRcm = false;
                    $igstRate = $cgstRate = $sgstRate = $cessRate = $cessFlat = 0.0;
                    $taxSource = 'ITEM_MASTER';
                } elseif ($item && $item->is_gst_applicable && (float) $item->rate_of_duty > 0) {
                    $taxability = 'TAXABLE';
                    $isRcm = false;
                    $cessRate = $cessFlat = 0.0;
                    $rate = (float) $item->rate_of_duty;
                    if (strtolower((string) $item->gst_type) === 'igst' || $isInterState) {
                        $igstRate = $rate;
                        $cgstRate = $sgstRate = 0.0;
                    } else {
                        $igstRate = 0.0;
                        $cgstRate = round($rate / 2, 2);
                        $sgstRate = round($rate / 2, 2);
                    }
                    $taxSource = 'ITEM_MASTER';
                } else {
                    $taxability = 'NON_GST';
                    $isRcm = false;
                    $igstRate = $cgstRate = $sgstRate = $cessRate = $cessFlat = 0.0;
                    $taxSource = 'DEFAULT';
                }
            }

            $igst = $cgst = $sgst = $cess = 0.0;

            if ($registrationType !== 'COMPOSITION' && $taxability === 'TAXABLE') {
                if ($isInterState) {
                    $igst = round($taxableAmount * $igstRate / 100, 2);
                } else {
                    $cgst = round($taxableAmount * $cgstRate / 100, 2);
                    $sgst = round($taxableAmount * $sgstRate / 100, 2);
                }
                $cess = round($taxableAmount * $cessRate / 100 + $quantity * $cessFlat, 2);
            }

            $lineTax = round($igst + $cgst + $sgst + $cess, 2);
            // Reverse-charge tax is paid by the recipient, so it is not added to the invoice total.
            $lineTotal = $isRcm ? $taxableAmount : round($taxableAmount + $lineTax, 2);

            $linesOut[] = [
                'stockItemId' => $stockItemId,
                'stockGroupId' => $stockGroupId,
                'accountLedgerId' => $accountLedgerId,
                'hsnSacCode' => $hsnCode,
                'taxabilityType' => $taxability,
                'taxSource' => $taxSource,
                'taxSlabId' => $slabId,
                'override' => $taxSource === 'OVERRIDE',
                'taxableValue' => $taxableAmount,
                'quantity' => $quantity,
                'unitPrice' => round($unitPrice, 2),
                'igstRate' => $igstRate,
                'igstAmount' => $igst,
                'cgstRate' => $cgstRate,
                'cgstAmount' => $cgst,
                'sgstRate' => $sgstRate,
                'sgstAmount' => $sgst,
                'cessRate' => $cessRate,
                'cessAmount' => $cess,
                'total' => $lineTotal,
                'isReverseCharge' => $isRcm,
                'itcEligibility' => $taxability === 'TAXABLE' ? 'ELIGIBLE' : 'INELIGIBLE',
            ];

            $totals['taxableValue'] += $taxableAmount;
            $totals['grandTotal'] += $lineTotal;

            if ($isRcm) {
                $rcm['igst'] += $igst;
                $rcm['cgst'] += $cgst;
                $rcm['sgst'] += $sgst;
                $rcm['cess'] += $cess;
            } else {
                $totals['igst'] += $igst;
                $totals['cgst'] += $cgst;
                $totals['sgst'] += $sgst;
                $totals['cess'] += $cess;
            }
        }

        foreach (array_keys($totals) as $key) {
            $totals[$key] = round($totals[$key], 2);
        }
        foreach (array_keys($rcm) as $key) {
            $rcm[$key] = round($rcm[$key], 2);
        }
        $rcm['total'] = round($rcm['igst'] + $rcm['cgst'] + $rcm['sgst'] + $rcm['cess'], 2);

        return [
            'supplierStateCode' => $supplierState,
            'placeOfSupplyStateCode' => $posState,
            'registrationType' => $registrationType,
            'isInterState' => $isInterState,
            'voucherCategoryCode' => $categoryCode,
            'lines' => $linesOut,
            'totals' => $totals,
            'rcm' => $rcm,
        ];
    }

    public function applyToVoucher(Voucher $voucher, array $data, AuditContext $ctx): array
    {
        $taxInput = $data['tax_calculation'] ?? $data['taxCalculation'] ?? $data['gst'] ?? null;
        $computed = null;

        if (is_array($taxInput)) {
            $categoryCode = $taxInput['voucherCategoryCode'] ?? $data['voucher_category_code'] ?? $this->categoryCode($voucher);
            $partyLedgerId = $taxInput['partyLedgerId'] ?? $data['party_ledger_id'] ?? $this->partyLedgerId($voucher);
            $computed = $this->calculate(array_merge($taxInput, [
                'companyId' => $taxInput['companyId'] ?? $voucher->company_id,
                'voucherDate' => $taxInput['voucherDate'] ?? $voucher->voucher_date?->toDateString(),
                'voucherCategoryCode' => $categoryCode,
                'partyLedgerId' => $partyLedgerId,
            ]));

            foreach ($computed['lines'] as $line) {
                VoucherTaxLine::query()->create([
                    'voucher_id' => $voucher->id,
                    'stock_item_id' => $line['stockItemId'],
                    'account_ledger_id' => $line['accountLedgerId'],
                    'hsn_sac_code' => $line['hsnSacCode'] ?: 'NA',
                    'taxability_type' => $line['taxabilityType'],
                    'taxable_value' => $line['taxableValue'],
                    'igst_rate' => $line['igstRate'],
                    'igst_amount' => $line['igstAmount'],
                    'cgst_rate' => $line['cgstRate'],
                    'cgst_amount' => $line['cgstAmount'],
                    'sgst_rate' => $line['sgstRate'],
                    'sgst_amount' => $line['sgstAmount'],
                    'cess_rate' => $line['cessRate'],
                    'cess_amount' => $line['cessAmount'],
                    'is_reverse_charge' => $line['isReverseCharge'],
                    'itc_eligibility' => $line['itcEligibility'],
                ]);
            }
        }

        if (isset($data['voucher_tax_lines']) && is_array($data['voucher_tax_lines'])) {
            foreach ($data['voucher_tax_lines'] as $line) {
                VoucherTaxLine::query()->create([
                    'voucher_id' => $voucher->id,
                    'stock_item_id' => $line['stock_item_id'] ?? $line['stockItemId'] ?? null,
                    'account_ledger_id' => $line['account_ledger_id'] ?? $line['accountLedgerId'] ?? null,
                    'hsn_sac_code' => $line['hsn_sac_code'] ?? $line['hsnSacCode'] ?? 'NA',
                    'taxability_type' => $line['taxability_type'] ?? $line['taxabilityType'] ?? 'TAXABLE',
                    'taxable_value' => $line['taxable_value'] ?? $line['taxableValue'] ?? 0,
                    'igst_rate' => $line['igst_rate'] ?? $line['igstRate'] ?? 0,
                    'igst_amount' => $line['igst_amount'] ?? $line['igstAmount'] ?? 0,
                    'cgst_rate' => $line['cgst_rate'] ?? $line['cgstRate'] ?? 0,
                    'cgst_amount' => $line['cgst_amount'] ?? $line['cgstAmount'] ?? 0,
                    'sgst_rate' => $line['sgst_rate'] ?? $line['sgstRate'] ?? 0,
                    'sgst_amount' => $line['sgst_amount'] ?? $line['sgstAmount'] ?? 0,
                    'cess_rate' => $line['cess_rate'] ?? $line['cessRate'] ?? 0,
                    'cess_amount' => $line['cess_amount'] ?? $line['cessAmount'] ?? 0,
                    'is_reverse_charge' => (bool) ($line['is_reverse_charge'] ?? $line['isReverseCharge'] ?? false),
                    'itc_eligibility' => $line['itc_eligibility'] ?? $line['itcEligibility'] ?? 'ELIGIBLE',
                ]);
            }
        }

        if ($computed) {
            $partyLedgerId = $taxInput['partyLedgerId'] ?? $data['party_ledger_id'] ?? $this->partyLedgerId($voucher);
            $this->postTaxEntries($voucher, $computed, $partyLedgerId, $ctx);

            AuditLogger::log(
                'TAXATION',
                'VOUCHER_TAX',
                $voucher->id,
                'CREATE',
                $ctx,
                null,
                null,
                $computed,
                $voucher->voucher_no,
            );
        }

        return $computed ?? [];
    }

    private function postTaxEntries(Voucher $voucher, array $computed, ?string $partyLedgerId, AuditContext $ctx): void
    {
        $categoryCode = strtoupper((string) ($computed['voucherCategoryCode'] ?? 'SALES'));
        $isOutput = in_array($categoryCode, ['SALES', 'DEBIT_NOTE', 'SALES_INVOICE', 'CREDIT_NOTE_SALES'], true);
        $companyId = $voucher->company_id;
        $totals = $computed['totals'];

        $componentAmounts = [
            'IGST' => $totals['igst'],
            'CGST' => $totals['cgst'],
            'SGST' => $totals['sgst'],
            'CESS' => $totals['cess'],
        ];

        $entries = [];
        $postingTotal = 0.0;
        foreach ($componentAmounts as $component => $amount) {
            if ($amount <= 0) {
                continue;
            }
            $mapping = $this->mapping($companyId, $component, $isOutput ? 'OUTPUT' : 'INPUT', null);
            if (! $mapping) {
                continue;
            }
            $postingTotal += $amount;
            $entries[] = $isOutput
                ? ['account_ledger_id' => $mapping->account_ledger_id, 'debit' => 0, 'credit' => $amount]
                : ['account_ledger_id' => $mapping->account_ledger_id, 'debit' => $amount, 'credit' => 0];
        }

        if ($entries === [] || $postingTotal <= 0 || ! $partyLedgerId) {
            $entries = [];
        } else {
            $entries[] = $isOutput
                ? ['account_ledger_id' => $partyLedgerId, 'debit' => $postingTotal, 'credit' => 0]
                : ['account_ledger_id' => $partyLedgerId, 'debit' => 0, 'credit' => $postingTotal];
        }

        // Reverse-charge tax: debit RCM ITC receivable and credit RCM payable ledgers.
        $rcm = $computed['rcm'] ?? ['total' => 0];
        if (($rcm['total'] ?? 0) > 0) {
            $rcmEntries = [];
            $rcmTotal = 0.0;
            $rcmCredit = 0.0;
            foreach (['IGST' => 'RCM_IGST_PAYABLE', 'CGST' => 'RCM_CGST_PAYABLE', 'SGST' => 'RCM_SGST_PAYABLE', 'CESS' => 'RCM_CESS_PAYABLE'] as $key => $component) {
                $amount = (float) ($rcm[strtolower($key)] ?? 0);
                if ($amount <= 0) {
                    continue;
                }
                $mapping = $this->mapping($companyId, $component, 'RCM', null);
                if (! $mapping) {
                    continue;
                }
                $rcmEntries[] = ['account_ledger_id' => $mapping->account_ledger_id, 'debit' => 0, 'credit' => $amount];
                $rcmCredit += $amount;
            }
            if ($rcmCredit > 0) {
                $rcmDebit = $this->mapping($companyId, 'RCM_ITC_RECEIVABLE', 'RCM', null);
                if ($rcmDebit) {
                    $rcmEntries[] = ['account_ledger_id' => $rcmDebit->account_ledger_id, 'debit' => $rcmCredit, 'credit' => 0];
                    $rcmTotal = $rcmCredit;
                }
            }
            if ($rcmTotal > 0) {
                $entries = array_merge($entries, $rcmEntries);
            }
        }

        $entries = array_values(array_filter($entries, fn ($e) => ($e['debit'] ?? 0) > 0 || ($e['credit'] ?? 0) > 0));
        $debitSum = array_sum(array_map(fn ($e) => (float) ($e['debit'] ?? 0), $entries));
        $creditSum = array_sum(array_map(fn ($e) => (float) ($e['credit'] ?? 0), $entries));
        if ($entries === [] || abs($debitSum - $creditSum) > 0.001) {
            return;
        }

        $order = (int) (DB::table('voucher_entries')->where('voucher_id', $voucher->id)->max('entry_order') ?? 0) + 1;
        foreach ($entries as $entry) {
            VoucherEntry::query()->create([
                'voucher_id' => $voucher->id,
                'entry_order' => $order++,
                'account_ledger_id' => $entry['account_ledger_id'],
                'debit' => round((float) $entry['debit'], 2),
                'credit' => round((float) $entry['credit'], 2),
                'remarks' => 'GST tax posting',
            ]);
        }

        AuditLogger::log('TAXATION', 'GST_LEDGER_POSTING', $voucher->id, 'POST', $ctx, null, null, ['entries' => $entries], $voucher->voucher_no);
    }

    private function mapping(?string $companyId, string $component, string $direction, ?float $rate): ?TaxLedgerMapping
    {
        $base = TaxLedgerMapping::query()
            ->where('tax_component', $component)
            ->where('direction', $direction)
            ->where(function ($q) use ($companyId) {
                $q->whereNull('company_id');
                if ($companyId) {
                    $q->orWhere('company_id', $companyId);
                }
            })
            ->orderByRaw('company_id IS NULL ASC');

        $candidates = [];
        if ($rate !== null) {
            $candidates[] = $rate;
        }
        $candidates[] = null;

        foreach ($candidates as $candidateRate) {
            $query = (clone $base);
            if ($candidateRate === null) {
                $query->whereNull('rate_percent');
            } else {
                $query->where('rate_percent', $candidateRate);
            }
            $found = $query->first();
            if ($found) {
                return $found;
            }
        }

        return (clone $base)->first();
    }

    private function resolveRegistration(?string $companyId, ?string $branchId, string $date): ?CompanyTaxRegistration
    {
        $query = CompanyTaxRegistration::query()
            ->where('is_active', true)
            ->whereDate('effective_from', '<=', $date)
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->orderByDesc('effective_from');

        if ($branchId) {
            $branch = (clone $query)->where('branch_id', $branchId)->first();
            if ($branch) {
                return $branch;
            }
        }

        return $query->first();
    }

    /**
     * Resolve one effective slab by hierarchy:
     * item override > item group (walk up parents) > ledger > HSN/SAC > company default.
     *
     * @return array{slab: ?GstTaxSlab, source: string}
     */
    private function resolveSlabWithSource(?string $companyId, string $date, ?string $stockItemId, ?string $stockGroupId, ?string $accountLedgerId, string $hsnCode, float $unitPrice): array
    {
        $base = GstTaxSlab::query()
            ->whereDate('effective_from', '<=', $date)
            ->when($companyId, fn ($q) => $q->where(function ($inner) use ($companyId) {
                $inner->whereNull('company_id')->orWhere('company_id', $companyId);
            }))
            ->orderByRaw('company_id IS NULL ASC')
            ->orderByDesc('effective_from')
            ->orderByDesc('created_at');

        $priceFilter = function ($query) use ($unitPrice) {
            return $query->where('min_unit_price', '<=', $unitPrice)
                ->where(function ($q) use ($unitPrice) {
                    $q->whereNull('max_unit_price')->orWhere('max_unit_price', '>=', $unitPrice);
                });
        };

        if ($stockItemId) {
            $slab = $priceFilter((clone $base)->where('stock_item_id', $stockItemId))->first();
            if ($slab) {
                return ['slab' => $slab, 'source' => 'ITEM'];
            }
        }

        if ($stockGroupId) {
            $visited = [];
            $currentGroupId = $stockGroupId;
            $depth = 0;
            while ($currentGroupId && ! in_array($currentGroupId, $visited, true) && $depth < 20) {
                $visited[] = $currentGroupId;
                $slab = $priceFilter((clone $base)->where('stock_group_id', $currentGroupId))->first();
                if ($slab) {
                    return ['slab' => $slab, 'source' => $depth === 0 ? 'ITEM_GROUP' : 'ITEM_GROUP_PARENT'];
                }
                $currentGroupId = DB::table('stock_groups')->where('id', $currentGroupId)->value('parent_id');
                $depth++;
            }
        }

        if ($accountLedgerId) {
            $slab = $priceFilter((clone $base)->where('account_ledger_id', $accountLedgerId))->first();
            if ($slab) {
                return ['slab' => $slab, 'source' => 'LEDGER'];
            }
        }

        if ($hsnCode !== '') {
            $hsn = TaxHsnSacMaster::query()
                ->where('code', $hsnCode)
                ->when($companyId, fn ($q) => $q->where(function ($inner) use ($companyId) {
                    $inner->whereNull('company_id')->orWhere('company_id', $companyId);
                }))
                ->orderByRaw('company_id IS NULL ASC')
                ->first();
            if ($hsn) {
                $slab = $priceFilter((clone $base)->where('hsn_sac_id', $hsn->id))->first();
                if ($slab) {
                    return ['slab' => $slab, 'source' => 'HSN'];
                }
            }
        }

        $slab = (clone $base)
            ->whereNull('stock_item_id')
            ->whereNull('stock_group_id')
            ->whereNull('account_ledger_id')
            ->whereNull('hsn_sac_id')
            ->first();
        if ($slab) {
            return ['slab' => $slab, 'source' => 'COMPANY'];
        }

        return ['slab' => null, 'source' => 'DEFAULT'];
    }

    private function categoryCode(Voucher $voucher): string
    {
        $type = DB::table('voucher_types')->where('id', $voucher->voucher_type_id)->first();
        $categoryId = $type->voucher_category_id ?? $type->category_id ?? null;

        return strtoupper((string) (DB::table('voucher_categories')->where('id', $categoryId)->value('code') ?? 'SALES'));
    }

    private function partyLedgerId(Voucher $voucher): ?string
    {
        $entries = DB::table('voucher_entries as ve')
            ->join('account_ledgers as al', 'al.id', '=', 've.account_ledger_id')
            ->where('ve.voucher_id', $voucher->id)
            ->whereIn('al.ledgerable_type', AccountLedger::partyLedgerTypeValues())
            ->value('ve.account_ledger_id');

        return $entries ?: null;
    }
}
