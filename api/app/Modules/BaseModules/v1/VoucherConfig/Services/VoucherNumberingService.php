<?php

namespace App\Modules\BaseModules\v1\VoucherConfig\Services;

use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClass;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherNumberAllocation;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherNumberingAuditLog;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherNumberingPolicy;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherNumberingSeries;
use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherNumberSequence;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

/**
 * Numbering is a dedicated domain service. Sequence allocation uses a locked
 * counter row inside a transaction plus a database unique constraint. It never
 * uses MAX(number) + 1.
 */
class VoucherNumberingService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function ensurePolicy(VoucherClass $voucherClass, array $data): VoucherNumberingPolicy
    {
        $this->assertAllowed('numbering_method', $data['numbering_method'] ?? 'automatic', 'methods');
        $this->assertAllowed('reset_frequency', $data['reset_frequency'] ?? 'financial_year', 'reset_frequencies');
        $this->assertAllowed('allocation_stage', $data['allocation_stage'] ?? 'on_save', 'allocation_stages');

        return VoucherNumberingPolicy::query()->updateOrCreate(
            ['voucher_class_id' => $voucherClass->id],
            [
                'numbering_method' => $data['numbering_method'] ?? 'automatic',
                'reset_frequency' => $data['reset_frequency'] ?? 'financial_year',
                'default_series_id' => $data['default_series_id'] ?? null,
                'allow_manual_override' => (bool) ($data['allow_manual_override'] ?? false),
                'allow_backdated_entry' => (bool) ($data['allow_backdated_entry'] ?? true),
                'allocation_stage' => $data['allocation_stage'] ?? 'on_save',
                'gap_policy' => $data['gap_policy'] ?? 'allow',
                'duplicate_policy' => $data['duplicate_policy'] ?? 'deny',
                'numbering_scope' => $data['numbering_scope'] ?? null,
                'status' => $data['status'] ?? 'active',
            ],
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function upsertSeries(VoucherClass $voucherClass, array $data): VoucherNumberingSeries
    {
        $this->validateSeriesPayload($data);
        $this->assertAllowed('reset_frequency', $data['reset_frequency'] ?? 'financial_year', 'reset_frequencies');

        $seriesCode = strtoupper(trim((string) ($data['series_code'] ?? '')));

        $series = isset($data['id'])
            ? VoucherNumberingSeries::query()->where('voucher_class_id', $voucherClass->id)->findOrFail($data['id'])
            : VoucherNumberingSeries::query()
                ->where('voucher_class_id', $voucherClass->id)
                ->where('series_code', $seriesCode)
                ->first()
                ?? new VoucherNumberingSeries(['voucher_class_id' => $voucherClass->id]);

        if (! $series->exists) {
            $series->fill([
                'voucher_class_id' => $voucherClass->id,
                'series_code' => strtoupper((string) $data['series_code']),
            ]);
        }

        foreach ([
            'prefix', 'suffix', 'starting_number', 'minimum_digits', 'reset_frequency',
            'branch_id', 'fiscal_year_id', 'active_from', 'active_to', 'priority', 'is_default', 'status',
        ] as $field) {
            if (array_key_exists($field, $data)) {
                $series->{$field} = $data[$field];
            }
        }

        if ($series->is_default) {
            VoucherNumberingSeries::query()
                ->where('voucher_class_id', $voucherClass->id)
                ->when($series->exists, fn ($query) => $query->where('id', '!=', $series->id))
                ->update(['is_default' => false]);
        }

        $series->save();

        return $series->fresh();
    }

    /**
     * @param  array<string, mixed>  $context
     */
    public function resolveSeries(VoucherClass $voucherClass, array $context = []): VoucherNumberingSeries
    {
        $date = $this->date($context);
        $branchId = $context['branch_id'] ?? null;
        $fiscalYearId = $context['fiscal_year_id'] ?? null;

        $candidates = VoucherNumberingSeries::query()
            ->where('voucher_class_id', $voucherClass->id)
            ->where('status', 'active')
            ->where(fn ($query) => $query->whereNull('branch_id')->orWhere('branch_id', $branchId))
            ->where(fn ($query) => $query->whereNull('fiscal_year_id')->orWhere('fiscal_year_id', $fiscalYearId))
            ->where(fn ($query) => $query->whereNull('active_from')->orWhere('active_from', '<=', $date->toDateString()))
            ->where(fn ($query) => $query->whereNull('active_to')->orWhere('active_to', '>=', $date->toDateString()))
            ->orderBy('priority')
            ->orderByDesc('is_default')
            ->get();

        if ($candidates->isEmpty()) {
            throw new RuntimeException('No numbering series matches this voucher context.');
        }

        $bestPriority = (int) $candidates->first()->priority;
        $top = $candidates->where('priority', $bestPriority);
        $defaults = $top->where('is_default', true);

        if ($defaults->count() > 1) {
            throw new RuntimeException('Numbering series selection is ambiguous: more than one default series matches.');
        }

        if ($defaults->count() === 1) {
            return $defaults->first();
        }

        if ($top->count() > 1) {
            $specific = $top->filter(fn ($series) => $series->branch_id !== null || $series->fiscal_year_id !== null);

            if ($specific->count() === 1) {
                return $specific->first();
            }

            throw new RuntimeException('Numbering series selection is ambiguous: several series match this context.');
        }

        return $top->first();
    }

    /**
     * Build a preview number without reserving it.
     *
     * @param  array<string, mixed>  $context
     */
    public function preview(VoucherNumberingSeries $series, array $context = []): string
    {
        $scope = $this->scopeKey($series, $context);
        $sequence = VoucherNumberSequence::query()
            ->where('series_id', $series->id)
            ->where('scope_key', $scope)
            ->first();

        $next = $sequence ? $sequence->current_number + 1 : (int) $series->starting_number;

        return $this->format($series, $next, $context);
    }

    /**
     * Allocate the next number atomically and store the allocation record.
     *
     * @param  array<string, mixed>  $context
     * @param  array<string, mixed>  $options
     * @return array{number: string, allocation: VoucherNumberAllocation, series: VoucherNumberingSeries}
     */
    public function allocate(VoucherClass $voucherClass, array $context = [], array $options = []): array
    {
        $policy = VoucherNumberingPolicy::query()->where('voucher_class_id', $voucherClass->id)->first();
        $method = (string) ($options['method'] ?? $policy?->numbering_method ?? 'automatic');
        $manualNumber = isset($options['manual_number']) ? trim((string) $options['manual_number']) : '';

        if (! empty($options['use_default_series'])) {
            $series = VoucherNumberingSeries::query()
                ->where('voucher_class_id', $voucherClass->id)
                ->where('is_default', true)
                ->where('status', 'active')
                ->first();

            if (! $series) {
                throw new RuntimeException('No default numbering series is configured.');
            }
        } else {
            $series = $this->resolveSeries($voucherClass, $context);
        }

        if ($method === 'manual' || $manualNumber !== '') {
            $allowed = in_array($method, ['automatic_with_override', 'external_reference'], true)
                || (bool) ($policy?->allow_manual_override ?? false);

            if ($manualNumber === '') {
                throw new InvalidArgumentException('Manual numbering needs a number.');
            }

            if (! $allowed) {
                throw new RuntimeException('Manual numbering is not allowed for this voucher class.');
            }

            $this->assertManualNumberAvailable($series, $manualNumber, $context);

            return $this->persistAllocation($series, $manualNumber, $context, $options, true);
        }

        return $this->allocateSequential($series, $context, $options);
    }

    /**
     * @param  array<string, mixed>  $context
     * @param  array<string, mixed>  $options
     * @return array{number: string, allocation: VoucherNumberAllocation, series: VoucherNumberingSeries}
     */
    private function allocateSequential(VoucherNumberingSeries $series, array $context, array $options): array
    {
        $scope = $this->scopeKey($series, $context);

        for ($attempt = 1; $attempt <= 3; $attempt++) {
            try {
                return DB::transaction(function () use ($series, $scope, $context, $options) {
                    /** @var VoucherNumberSequence|null $sequence */
                    $sequence = VoucherNumberSequence::query()
                        ->where('series_id', $series->id)
                        ->where('scope_key', $scope)
                        ->lockForUpdate()
                        ->first();

                    if (! $sequence) {
                        $sequence = VoucherNumberSequence::query()->create([
                            'series_id' => $series->id,
                            'scope_key' => $scope,
                            'current_number' => max(0, (int) $series->starting_number - 1),
                        ]);

                        $sequence = VoucherNumberSequence::query()
                            ->whereKey($sequence->getKey())
                            ->lockForUpdate()
                            ->first();
                    }

                    $previous = (int) $sequence->current_number;
                    $next = $previous + 1;
                    $sequence->update(['current_number' => $next]);

                    return $this->persistAllocation(
                        $series,
                        $this->format($series, $next, $context),
                        $context,
                        $options,
                        false,
                        $sequence,
                        $previous,
                        $next,
                    );
                });
            } catch (UniqueConstraintViolationException $exception) {
                if ($attempt === 3) {
                    throw $exception;
                }
            }
        }

        throw new RuntimeException('Unable to allocate a voucher number.');
    }

    /**
     * @param  array<string, mixed>  $context
     * @param  array<string, mixed>  $options
     * @return array{number: string, allocation: VoucherNumberAllocation, series: VoucherNumberingSeries}
     */
    private function persistAllocation(
        VoucherNumberingSeries $series,
        string $number,
        array $context,
        array $options,
        bool $manual,
        ?VoucherNumberSequence $sequence = null,
        int $previous = 0,
        int $newNumber = 0,
    ): array {
        $scope = $this->scopeKey($series, $context);

        if ($manual) {
            $sequence = $sequence ?: VoucherNumberSequence::query()
                ->where('series_id', $series->id)
                ->where('scope_key', $scope)
                ->first();

            if (! $sequence) {
                $sequence = VoucherNumberSequence::query()->create([
                    'series_id' => $series->id,
                    'scope_key' => $scope,
                    'current_number' => max(0, (int) $series->starting_number - 1),
                ]);
            }
        }

        $allocation = VoucherNumberAllocation::query()->create([
            'series_id' => $series->id,
            'sequence_id' => $sequence->id,
            'scope_key' => $scope,
            'voucher_id' => $options['voucher_id'] ?? null,
            'allocated_number' => $number,
            'previous_number' => $previous,
            'new_number' => $manual ? (int) ($sequence->current_number) : $newNumber,
            'is_manual' => $manual,
            'reason' => $options['reason'] ?? null,
            'allocated_by' => $options['user_id'] ?? null,
            'allocated_at' => now(),
            'status' => 'allocated',
        ]);

        VoucherNumberingAuditLog::query()->create([
            'allocation_id' => $allocation->id,
            'series_id' => $series->id,
            'action' => $manual ? 'number_allocated_manually' : 'number_allocated',
            'user_id' => $options['user_id'] ?? null,
            'details' => [
                'number' => $number,
                'scope_key' => $scope,
                'previous' => $previous,
                'new' => $allocation->new_number,
            ],
            'created_at' => now(),
        ]);

        return ['number' => $number, 'allocation' => $allocation, 'series' => $series];
    }

    public function format(VoucherNumberingSeries $series, int $sequence, array $context = []): string
    {
        $digits = max(1, (int) $series->minimum_digits);
        $padded = str_pad((string) $sequence, $digits, '0', STR_PAD_LEFT);
        $raw = (string) $series->prefix.$padded.(string) $series->suffix;

        return $this->replaceTokens($raw, $context);
    }

    /**
     * @param  array<string, mixed>  $context
     */
    public function scopeKey(VoucherNumberingSeries $series, array $context = []): string
    {
        $date = $this->date($context);
        $branch = (string) ($context['branch_id'] ?? 'none');

        $period = match ((string) $series->reset_frequency) {
            'never' => 'global',
            'calendar_year' => 'y:'.$date->format('Y'),
            'monthly' => 'm:'.$date->format('Y-m'),
            'daily' => 'd:'.$date->format('Y-m-d'),
            default => 'fy:'.(string) ($context['fiscal_year_id'] ?? $this->fiscalYearLabel($date)),
        };

        return $period.'|b:'.$branch;
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function replaceTokens(string $value, array $context): string
    {
        $date = $this->date($context);
        $label = (string) ($context['fiscal_year_label'] ?? $this->fiscalYearLabel($date));
        $parts = explode('-', $label);
        $short = isset($parts[1]) ? substr($parts[1], -2) : substr((string) ($date->year + 1), -2);

        return strtr($value, [
            '{FY}' => $label,
            '{FY_SHORT}' => $short,
            '{YEAR}' => $date->format('Y'),
            '{MONTH}' => $date->format('m'),
            '{DAY}' => $date->format('d'),
            '{BRANCH}' => (string) ($context['branch_code'] ?? ''),
            '{COMPANY}' => (string) ($context['company_code'] ?? ''),
        ]);
    }

    private function fiscalYearLabel(CarbonImmutable $date): string
    {
        $start = $date->month >= 4 ? $date->year : $date->year - 1;

        return sprintf('%d-%s', $start, substr((string) ($start + 1), -2));
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function date(array $context): CarbonImmutable
    {
        return isset($context['date'])
            ? CarbonImmutable::parse((string) $context['date'])
            : CarbonImmutable::now();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function validateSeriesPayload(array $data): void
    {
        $code = strtoupper(trim((string) ($data['series_code'] ?? '')));

        if ($code === '') {
            throw new InvalidArgumentException('Series code is required.');
        }

        $tokens = (array) config('voucher_configuration.numbering.tokens', []);
        $raw = (string) ($data['prefix'] ?? '').(string) ($data['suffix'] ?? '');

        if (preg_match_all('/\{([A-Z_]+)\}/', $raw, $matches)) {
            foreach ($matches[1] as $token) {
                if (! in_array($token, $tokens, true)) {
                    throw new InvalidArgumentException("Unsupported numbering token [{$token}].");
                }
            }
        }

        if (preg_match('/\{[^}]*$/', $raw)) {
            throw new InvalidArgumentException('Numbering format has an unfinished token.');
        }
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function assertManualNumberAvailable(VoucherNumberingSeries $series, string $number, array $context): void
    {
        $exists = VoucherNumberAllocation::query()
            ->where('series_id', $series->id)
            ->where('scope_key', $this->scopeKey($series, $context))
            ->where('allocated_number', $number)
            ->exists();

        if ($exists) {
            throw new InvalidArgumentException('This voucher number is already allocated.');
        }
    }

    private function assertAllowed(string $field, string $value, string $listKey): void
    {
        $allowed = (array) config('voucher_configuration.numbering.'.$listKey, []);

        if (! in_array($value, $allowed, true)) {
            throw new InvalidArgumentException("Unsupported {$field} [{$value}].");
        }
    }
}
