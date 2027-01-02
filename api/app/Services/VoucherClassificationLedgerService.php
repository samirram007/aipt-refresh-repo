<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class VoucherClassificationLedgerService
{
    public function getLedgers(string $classificationId, string $targetField = 'PARTY_LEDGER'): array
    {
        return $this->ledgers($classificationId, $targetField);
    }

    public function ledgers(string $classificationId, string $targetField = 'PARTY_LEDGER'): array
    {
        $filters = DB::table('voucher_classification_filters')
            ->where('voucher_classification_id', $classificationId)
            ->where('target_field', $targetField)
            ->get();

        $includeGroups = $filters->where('filter_mode', 'INCLUDE')->pluck('account_group_id')->filter()->values()->all();
        $excludeGroups = $filters->where('filter_mode', 'EXCLUDE')->pluck('account_group_id')->filter()->values()->all();

        $groups = DB::table('account_groups')->get();
        $childrenByParent = [];
        foreach ($groups as $group) {
            $childrenByParent[$group->parent_id ?? 'root'][] = $group->id;
        }

        $collectSubtree = function (array $roots) use (&$collectSubtree, $childrenByParent): array {
            $result = [];
            foreach ($roots as $root) {
                $result[] = $root;
                $children = $childrenByParent[$root] ?? [];
                $result = array_merge($result, $collectSubtree($children));
            }

            return array_values(array_unique($result));
        };

        $included = $includeGroups ? $collectSubtree($includeGroups) : $groups->pluck('id')->all();
        $excluded = $excludeGroups ? $collectSubtree($excludeGroups) : [];

        $eligibleGroupIds = array_values(array_diff($included, $excluded));

        if (empty($eligibleGroupIds)) {
            $eligibleGroupIds = $groups->pluck('id')->all();
        }

        return DB::table('account_ledgers')
            ->whereIn('account_group_id', $eligibleGroupIds)
            ->get()
            ->all();
    }

    public function filterLedgers(string $classificationId, string $targetField = 'PARTY_LEDGER'): array
    {
        return $this->ledgers($classificationId, $targetField);
    }

    public function allowedLedgers(string $classificationId, string $targetField = 'PARTY_LEDGER'): array
    {
        return $this->ledgers($classificationId, $targetField);
    }
}
