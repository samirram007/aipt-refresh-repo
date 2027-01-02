<?php

namespace App\Modules\TransactionModules\v1\Distribution\Services;

use App\Modules\TransactionModules\v1\Distribution\Exceptions\CreditLimitExceededException;
use App\Modules\TransactionModules\v1\Distribution\Models\PartyDistributionProfile;
use App\Services\AuditLogger;
use App\Support\AuditContext;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CreditControlService
{
    public function check(string $partyLedgerId, string $voucherDate, float $additionalAmount, bool $override = false, ?AuditContext $ctx = null): array
    {
        $profile = PartyDistributionProfile::query()->where('account_ledger_id', $partyLedgerId)->first();
        if (! $profile || (float) $profile->credit_limit <= 0) {
            return [
                'checked' => false,
                'currentExposure' => 0.0,
                'creditLimit' => (float) ($profile?->credit_limit ?? 0),
                'overdueAmount' => 0.0,
                'availableCredit' => null,
            ];
        }

        $currentExposure = (float) DB::table('voucher_entries')
            ->where('account_ledger_id', $partyLedgerId)
            ->selectRaw('COALESCE(SUM(COALESCE(debit, 0) - COALESCE(credit, 0)), 0) as exposure')
            ->value('exposure');

        $overdueAmount = $this->overdueAmount($partyLedgerId, $voucherDate, (int) $profile->credit_days);
        $creditLimit = (float) $profile->credit_limit;
        $projected = round($currentExposure + $additionalAmount + $overdueAmount, 2);

        $result = [
            'checked' => true,
            'currentExposure' => round($currentExposure, 2),
            'creditLimit' => $creditLimit,
            'overdueAmount' => round($overdueAmount, 2),
            'availableCredit' => round(max(0, $creditLimit - $currentExposure - $overdueAmount), 2),
            'projectedExposure' => $projected,
            'overridden' => false,
        ];

        if ($projected > $creditLimit && (bool) $profile->block_on_credit_exceed) {
            if ($override && $ctx?->isAdmin) {
                $result['overridden'] = true;
                AuditLogger::log(
                    'DISTRIBUTION',
                    'CREDIT_OVERRIDE',
                    $profile->id,
                    'CREDIT_OVERRIDE',
                    $ctx,
                    'Admin credit limit override',
                    ['creditLimit' => $creditLimit, 'projectedExposure' => $projected],
                    $result,
                    $voucherDate,
                );

                return $result;
            }

            throw new CreditLimitExceededException([
                'code' => 'CREDIT_LIMIT_EXCEEDED',
                'currentExposure' => round($currentExposure, 2),
                'creditLimit' => $creditLimit,
                'overdueAmount' => round($overdueAmount, 2),
                'projectedExposure' => $projected,
            ]);
        }

        return $result;
    }

    private function overdueAmount(string $partyLedgerId, string $voucherDate, int $creditDays): float
    {
        $cutoff = Carbon::parse($voucherDate)->subDays(max(0, $creditDays))->toDateString();

        try {
            return round((float) DB::table('vouchers as v')
                ->where('v.party_ledger_id', $partyLedgerId)
                ->where('v.is_cancelled', false)
                ->whereDate('v.voucher_date', '<', $cutoff)
                ->whereNotExists(function ($q) {
                    $q->select(DB::raw(1))
                        ->from('voucher_references as vr')
                        ->whereColumn('vr.ref_voucher_id', 'v.id')
                        ->whereIn('vr.type', ['payment', 'receipt']);
                })
                ->sum(DB::raw('COALESCE(v.total_amount, 0)')), 2);
        } catch (\Throwable) {
            return 0.0;
        }
    }
}
