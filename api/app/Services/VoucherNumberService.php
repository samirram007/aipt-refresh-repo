<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoucherNumberService
{
    public function previewNextNumber(array $params): string
    {
        $rule = $this->resolveRule($params);
        if (! $rule) {
            return '';
        }

        $periodKey = $this->periodKey($rule, $params);
        $branchBucket = $this->branchBucket($rule, $params);

        $sequence = DB::table('voucher_no_sequences')
            ->where('voucher_no_config_id', $rule->id)
            ->where('period_key', $periodKey)
            ->where('branch_id', $branchBucket)
            ->first();

        $current = $sequence
            ? ((int) $sequence->current_number + 1)
            : (int) ($rule->starting_number ?? 1);

        return $this->format($rule, $current, $params, $periodKey);
    }

    public function consumeNextNumber($tx, array $params): string
    {
        $conn = $this->connection($tx);
        $rule = $this->resolveRule($params);
        if (! $rule) {
            return (string) ($params['voucher_no'] ?? '');
        }

        $periodKey = $this->periodKey($rule, $params);
        $branchBucket = $this->branchBucket($rule, $params);

        $current = null;

        $sequence = $conn->table('voucher_no_sequences')
            ->where('voucher_no_config_id', $rule->id)
            ->where('period_key', $periodKey)
            ->where('branch_id', $branchBucket)
            ->lockForUpdate()
            ->first();

        if (! $sequence) {
            $current = (int) ($rule->starting_number ?? 1);
            $conn->table('voucher_no_sequences')->insert([
                'id' => (string) Str::uuid7(),
                'voucher_no_config_id' => $rule->id,
                'period_key' => $periodKey,
                'branch_id' => $branchBucket,
                'current_number' => $current,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $current = (int) $sequence->current_number + 1;
            $conn->table('voucher_no_sequences')
                ->where('id', $sequence->id)
                ->update([
                    'current_number' => $current,
                    'updated_at' => now(),
                ]);
        }

        return $this->format($rule, $current, $params, $periodKey);
    }

    protected function connection($tx)
    {
        if (is_object($tx) && method_exists($tx, 'table')) {
            return $tx;
        }

        return DB::connection();
    }

    protected function resolveRule(array $params): ?object
    {
        $typeId = $params['voucher_type_id'] ?? $params['voucherTypeId'] ?? null;
        if (! $typeId) {
            return null;
        }

        $type = DB::table('voucher_types')->where('id', $typeId)->first();
        $targetId = $typeId;

        if ($type) {
            $mode = $type->numbering_mode ?? 'OWN_SERIES';
            $parentId = $type->parent_type_id ?? $type->parent_id ?? null;
            if ($mode === 'INHERIT_PARENT' && $parentId) {
                $targetId = $parentId;
            }
        }

        $date = $this->dateString($params);

        $query = DB::table('voucher_nos')->where('voucher_type_id', $targetId);

        if (array_key_exists('effective_from', (array) $this->firstRow($query)) || true) {
            $query->where(function ($q) use ($date) {
                $q->whereNull('effective_from')->orWhere('effective_from', '<=', $date);
            });
        }

        $rule = $query->orderByDesc('effective_from')->first();

        if (! $rule) {
            $rule = DB::table('voucher_nos')->where('voucher_type_id', $targetId)->orderByDesc('created_at')->first();
        }

        return $rule;
    }

    protected function firstRow($query): ?object
    {
        return null;
    }

    protected function dateString(array $params): string
    {
        return (string) ($params['voucher_date'] ?? $params['date'] ?? $params['voucherDate'] ?? now()->toDateString());
    }

    protected function periodKey(object $rule, array $params): string
    {
        $reset = strtoupper((string) ($rule->reset_period ?? 'YEARLY'));
        $date = $this->dateString($params);

        if ($reset === 'NEVER') {
            return 'ALL';
        }

        $dt = new \DateTime($date);

        if ($reset === 'YEARLY') {
            $year = (int) $dt->format('Y');
            $month = (int) $dt->format('n');
            if ($month >= 4) {
                $start = $year;
            } else {
                $start = $year - 1;
            }
            $end = ($start + 1) % 100;

            return sprintf('%d-%02d', $start, $end);
        }

        if ($reset === 'MONTHLY') {
            return $dt->format('Y-m');
        }

        if ($reset === 'DAILY') {
            return $dt->format('Y-m-d');
        }

        return 'ALL';
    }

    protected function branchBucket(object $rule, array $params): int
    {
        $branchId = $params['branch_id'] ?? $params['branchId'] ?? 0;

        if (! (bool) ($rule->is_branch_wise ?? false)) {
            return 0;
        }

        return (int) $branchId;
    }

    protected function format(object $rule, int $current, array $params, string $periodKey): string
    {
        $date = $this->dateString($params);
        $dt = new \DateTime($date);

        $fyLabel = $periodKey;
        if ($periodKey === 'ALL') {
            $fyLabel = (int) $dt->format('Y').'-'.substr((string) ((int) $dt->format('Y') + 1), -2);
        }

        $parts = explode('-', $fyLabel);
        $fyShort = isset($parts[1]) ? substr($parts[1], -2) : substr((string) ((int) $dt->format('Y') + 1), -2);

        $zeroPadding = (int) ($rule->zero_padding ?? 4);
        $seq = str_pad((string) $current, $zeroPadding, '0', STR_PAD_LEFT);

        $pattern = (string) ($rule->format_pattern ?? '{PREFIX}{SEQ}{SUFFIX}');

        $tokens = [
            '{PREFIX}' => (string) ($rule->prefix ?? ''),
            '{SUFFIX}' => (string) ($rule->suffix ?? ''),
            '{BRANCH}' => (string) ($params['branch_code'] ?? ($params['branch_id'] ?? '')),
            '{FY}' => $fyLabel,
            '{FY_SHORT}' => $fyShort,
            '{YYYY}' => $dt->format('Y'),
            '{YY}' => $dt->format('y'),
            '{MM}' => $dt->format('m'),
            '{MMM}' => $dt->format('M'),
            '{DD}' => $dt->format('d'),
            '{SEQ}' => $seq,
        ];

        return strtr($pattern, $tokens);
    }
}
