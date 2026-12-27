<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Services;

use App\Modules\TenantModules\v1\AccountLedger\Models\AccountLedger;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

/**
 * Server-side ledger eligibility. The frontend may filter ledger lists, but
 * posting must call this service again.
 */
class LedgerEligibilityService
{
    /**
     * @param  array<string, mixed>  $configuration
     */
    public function isEligible(string $ledgerId, array $configuration): bool
    {
        $ledger = AccountLedger::query()->find($ledgerId);

        if (! $ledger) {
            return false;
        }

        return $this->evaluate($ledger, (array) ($configuration['ledger_rules']['rules'] ?? []));
    }

    /**
     * @param  array<string, mixed>  $configuration
     */
    public function assertEligible(string $ledgerId, array $configuration): void
    {
        if (! $this->isEligible($ledgerId, $configuration)) {
            abort(422, 'The selected ledger is not allowed for this voucher configuration.');
        }
    }

    /**
     * @param  array<string, mixed>  $configuration
     * @return Collection<int, AccountLedger>
     */
    public function allowedLedgers(array $configuration): Collection
    {
        $rules = (array) ($configuration['ledger_rules']['rules'] ?? []);

        return AccountLedger::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get()
            ->filter(fn (AccountLedger $ledger) => $this->evaluate($ledger, $rules))
            ->values();
    }

    /**
     * Combine voucher rules with the allowed/excluded groups of one screen
     * component (for example party_ledger).
     *
     * @param  array<string, mixed>  $component
     * @param  array<string, mixed>  $configuration
     */
    public function isEligibleForComponent(string $ledgerId, array $component, array $configuration): bool
    {
        if (! $this->isEligible($ledgerId, $configuration)) {
            return false;
        }

        $ledger = AccountLedger::query()->find($ledgerId);

        if (! $ledger) {
            return false;
        }

        $settings = (array) ($component['settings'] ?? []);
        $allowedGroups = array_filter((array) ($settings['allowed_groups'] ?? []));
        $excludedGroups = array_filter((array) ($settings['excluded_groups'] ?? []));
        $allowedLedgers = array_filter((array) ($settings['allowed_ledgers'] ?? []));
        $excludedLedgers = array_filter((array) ($settings['excluded_ledgers'] ?? []));

        if ($allowedLedgers !== [] && ! in_array($ledger->id, $allowedLedgers, true)) {
            return false;
        }

        if (in_array($ledger->id, $excludedLedgers, true)) {
            return false;
        }

        if ($allowedGroups !== [] && ! in_array($ledger->account_group_id, $allowedGroups, true)) {
            return false;
        }

        if (in_array($ledger->account_group_id, $excludedGroups, true)) {
            return false;
        }

        return true;
    }

    /**
     * @param  array<int, array<string, mixed>>  $rules
     */
    private function evaluate(AccountLedger $ledger, array $rules): bool
    {
        $rules = (new SupportCollection($rules))
            ->filter(fn ($rule) => is_array($rule) && ($rule['active'] ?? true) !== false)
            ->sortByDesc(fn ($rule) => (int) ($rule['priority'] ?? 0))
            ->values();

        $includes = $rules->filter(fn ($rule) => str_starts_with((string) ($rule['type'] ?? ''), 'include_'));
        $excludes = $rules->filter(fn ($rule) => str_starts_with((string) ($rule['type'] ?? ''), 'exclude_'));

        $included = $includes->isEmpty()
            ? true
            : $includes->contains(fn ($rule) => $this->matches($ledger, $rule));

        if (! $included) {
            return false;
        }

        return ! $excludes->contains(fn ($rule) => $this->matches($ledger, $rule));
    }

    /**
     * @param  array<string, mixed>  $rule
     */
    private function matches(AccountLedger $ledger, array $rule): bool
    {
        return match ((string) ($rule['type'] ?? '')) {
            'include_ledger', 'exclude_ledger' => ($rule['ledger_id'] ?? null) === $ledger->id,
            'include_group', 'exclude_group' => ($rule['group_id'] ?? null) === $ledger->account_group_id,
            default => false,
        };
    }
}
