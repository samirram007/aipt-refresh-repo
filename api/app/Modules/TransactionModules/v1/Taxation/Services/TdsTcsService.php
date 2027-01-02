<?php

namespace App\Modules\TransactionModules\v1\Taxation\Services;

use App\Modules\TransactionModules\v1\Taxation\Models\PartyTaxProfile;
use App\Modules\TransactionModules\v1\Taxation\Models\TdsTcsSection;
use App\Modules\TransactionModules\v1\Taxation\Models\VoucherTdsTcsEntry;
use App\Modules\TransactionModules\v1\Voucher\Models\Voucher;
use App\Modules\TransactionModules\v1\VoucherEntry\Models\VoucherEntry;
use App\Services\AuditLogger;
use App\Support\AuditContext;
use Illuminate\Support\Facades\DB;

class TdsTcsService
{
    public function calculate(array $input): array
    {
        $category = strtoupper((string) ($input['taxCategory'] ?? $input['tax_category'] ?? 'TDS'));
        $companyId = $input['companyId'] ?? $input['company_id'] ?? null;
        $voucherDate = (string) ($input['voucherDate'] ?? $input['voucher_date'] ?? now()->toDateString());
        $partyLedgerId = $input['partyLedgerId'] ?? $input['party_ledger_id'] ?? null;
        $baseAmount = round((float) ($input['baseAmount'] ?? $input['base_amount'] ?? 0), 2);
        $sectionId = $input['sectionId'] ?? $input['section_id'] ?? null;

        $profile = $partyLedgerId ? PartyTaxProfile::query()->where('account_ledger_id', $partyLedgerId)->first() : null;
        $applicableFlag = $category === 'TDS' ? (bool) ($profile?->is_tds_applicable ?? false) : (bool) ($profile?->is_tcs_applicable ?? false);

        if ($profile && ! $applicableFlag && ! $sectionId) {
            return [
                'applicable' => false,
                'taxCategory' => $category,
                'sectionId' => null,
                'sectionCode' => null,
                'baseAmount' => $baseAmount,
                'appliedRate' => 0.0,
                'taxAmount' => 0.0,
                'reason' => 'NOT_APPLICABLE',
            ];
        }

        if (! $sectionId && $profile) {
            $sectionId = $category === 'TDS' ? $profile->default_tds_section_id : $profile->default_tcs_section_id;
        }

        $effectiveCompany = $companyId ?? $profile?->company_id;

        if ($sectionId) {
            $section = TdsTcsSection::query()
                ->whereKey($sectionId)
                ->where('tax_category', $category)
                ->where('is_active', true)
                ->whereDate('effective_from', '<=', $voucherDate)
                ->when($effectiveCompany, fn ($q) => $q->where(function ($inner) use ($effectiveCompany) {
                    $inner->whereNull('company_id')->orWhere('company_id', $effectiveCompany);
                }))
                ->first();
        } else {
            $section = TdsTcsSection::query()
                ->where('tax_category', $category)
                ->where('is_active', true)
                ->whereDate('effective_from', '<=', $voucherDate)
                ->when($effectiveCompany, fn ($q) => $q->where(function ($inner) use ($effectiveCompany) {
                    $inner->whereNull('company_id')->orWhere('company_id', $effectiveCompany);
                }))
                ->orderByDesc('effective_from')
                ->first();
        }

        if (! $section) {
            return [
                'applicable' => false,
                'taxCategory' => $category,
                'sectionId' => null,
                'sectionCode' => null,
                'baseAmount' => $baseAmount,
                'appliedRate' => 0.0,
                'taxAmount' => 0.0,
                'reason' => 'NO_SECTION',
            ];
        }

        $pan = $input['pan'] ?? $profile?->pan;
        $hasPan = is_string($pan) && preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', strtoupper($pan)) === 1;
        $rate = $hasPan ? (float) $section->rate_with_pan : (float) $section->rate_without_pan;

        if ($profile && $profile->lower_deduction_rate !== null
            && $profile->lower_deduction_cert_no
            && (! $profile->lower_deduction_valid_to || $profile->lower_deduction_valid_to->toDateString() >= $voucherDate)) {
            $rate = min($rate, (float) $profile->lower_deduction_rate);
        }

        $singleThreshold = (float) $section->single_txn_threshold;
        $annualThreshold = (float) $section->annual_aggregate_threshold;
        $aggregate = $this->aggregateFor($section, $partyLedgerId, $voucherDate, $effectiveCompany);

        $thresholdMet = true;
        if ($singleThreshold > 0 || $annualThreshold > 0) {
            $thresholdMet = ($singleThreshold > 0 && $baseAmount >= $singleThreshold)
                || ($annualThreshold > 0 && ($aggregate + $baseAmount) >= $annualThreshold);
        }

        if (! $thresholdMet || $baseAmount <= 0) {
            return [
                'applicable' => false,
                'taxCategory' => $category,
                'sectionId' => $section->id,
                'sectionCode' => $section->section_code,
                'baseAmount' => $baseAmount,
                'appliedRate' => 0.0,
                'taxAmount' => 0.0,
                'reason' => 'THRESHOLD_NOT_MET',
            ];
        }

        $taxAmount = round($baseAmount * $rate / 100, 2);

        return [
            'applicable' => true,
            'taxCategory' => $category,
            'sectionId' => $section->id,
            'sectionCode' => $section->section_code,
            'partyLedgerId' => $partyLedgerId,
            'panQuoted' => $hasPan ? strtoupper($pan) : null,
            'baseAmount' => $baseAmount,
            'appliedRate' => $rate,
            'taxAmount' => $taxAmount,
            'thresholdApplied' => $singleThreshold > 0 || $annualThreshold > 0,
        ];
    }

    public function applyToVoucher(Voucher $voucher, array $data, AuditContext $ctx): array
    {
        $requests = [];
        if (isset($data['tds']) && is_array($data['tds'])) {
            $requests[] = array_merge(['taxCategory' => 'TDS'], $data['tds']);
        }
        if (isset($data['tcs']) && is_array($data['tcs'])) {
            $requests[] = array_merge(['taxCategory' => 'TCS'], $data['tcs']);
        }
        if (isset($data['tds_tcs']) && is_array($data['tds_tcs'])) {
            foreach ($data['tds_tcs'] as $request) {
                $requests[] = $request;
            }
        }

        $results = [];
        foreach ($requests as $request) {
            $input = array_merge($request, [
                'companyId' => $request['companyId'] ?? $voucher->company_id,
                'voucherDate' => $request['voucherDate'] ?? $voucher->voucher_date?->toDateString(),
                'partyLedgerId' => $request['partyLedgerId'] ?? $data['party_ledger_id'] ?? null,
            ]);
            $result = $this->calculate($input);
            $results[] = $result;
            if (! $result['applicable']) {
                continue;
            }

            $section = TdsTcsSection::query()->findOrFail($result['sectionId']);
            VoucherTdsTcsEntry::query()->create([
                'voucher_id' => $voucher->id,
                'section_id' => $section->id,
                'party_ledger_id' => $result['partyLedgerId'],
                'pan_quoted' => $result['panQuoted'],
                'base_amount' => $result['baseAmount'],
                'applied_rate' => $result['appliedRate'],
                'tax_amount' => $result['taxAmount'],
                'status' => 'DEDUCTED',
            ]);

            $partyLedger = $result['partyLedgerId'];
            $payableLedger = $section->payable_ledger_id;
            if ($partyLedger && $payableLedger && $result['taxAmount'] > 0) {
                $order = (int) (DB::table('voucher_entries')->where('voucher_id', $voucher->id)->max('entry_order') ?? 0) + 1;
                VoucherEntry::query()->create([
                    'voucher_id' => $voucher->id,
                    'entry_order' => $order++,
                    'account_ledger_id' => $partyLedger,
                    'debit' => $result['taxAmount'],
                    'credit' => 0,
                    'remarks' => $section->tax_category.' '.$section->section_code,
                ]);
                VoucherEntry::query()->create([
                    'voucher_id' => $voucher->id,
                    'entry_order' => $order++,
                    'account_ledger_id' => $payableLedger,
                    'debit' => 0,
                    'credit' => $result['taxAmount'],
                    'remarks' => $section->tax_category.' '.$section->section_code,
                ]);
            }
        }

        if ($results !== []) {
            AuditLogger::log('TAXATION', 'VOUCHER_TDS_TCS', $voucher->id, 'CREATE', $ctx, null, null, ['results' => $results], $voucher->voucher_no);
        }

        return $results;
    }

    private function aggregateFor(TdsTcsSection $section, ?string $partyLedgerId, string $voucherDate, ?string $companyId): float
    {
        $yearStart = date('Y').'-04-01';
        if ($voucherDate < $yearStart) {
            $yearStart = (date('Y') - 1).'-04-01';
        }

        $query = DB::table('voucher_tds_tcs_entries as vte')
            ->join('vouchers as v', 'v.id', '=', 'vte.voucher_id')
            ->where('vte.section_id', $section->id)
            ->whereDate('v.voucher_date', '>=', $yearStart)
            ->whereDate('v.voucher_date', '<=', $voucherDate);

        if ($partyLedgerId) {
            $query->where('vte.party_ledger_id', $partyLedgerId);
        }
        if ($companyId) {
            $query->where('v.company_id', $companyId);
        }

        return round((float) $query->sum('vte.base_amount'), 2);
    }
}
