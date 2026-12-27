<?php

namespace App\Modules\TenantModules\v1\Document\Support;

final class DocumentMeta
{
    /** @var array<string, string> */
    public const TYPES = [
        'general' => 'General',
        'invoice' => 'Invoice',
        'quotation' => 'Quotation',
        'purchase_order' => 'Purchase Order',
        'contract' => 'Contract',
        'receipt' => 'Receipt',
        'voucher' => 'Voucher',
        'report' => 'Report',
        'other' => 'Other',
    ];

    /** @var array<string, string> */
    public const STATUSES = [
        'draft' => 'Draft',
        'in_review' => 'In Review',
        'approved' => 'Approved',
        'published' => 'Published',
        'archived' => 'Archived',
    ];

    /** @var array<string, list<string>> */
    public const TRANSITIONS = [
        'draft' => ['in_review', 'archived'],
        'in_review' => ['approved', 'draft', 'archived'],
        'approved' => ['published', 'archived'],
        'published' => ['archived'],
        'archived' => ['draft'],
    ];

    /**
     * @return list<string>
     */
    public static function typeValues(): array
    {
        return array_keys(self::TYPES);
    }

    /**
     * @return list<string>
     */
    public static function statusValues(): array
    {
        return array_keys(self::STATUSES);
    }

    /**
     * @return array{types: list<array{value: string, label: string}>, statuses: list<array{value: string, label: string}>, transitions: array<string, list<string>>}
     */
    public static function toArray(): array
    {
        return [
            'types' => self::options(self::TYPES),
            'statuses' => self::options(self::STATUSES),
            'transitions' => self::TRANSITIONS,
        ];
    }

    public static function canTransition(string $from, string $to): bool
    {
        if ($from === $to) {
            return true;
        }

        return in_array($to, self::TRANSITIONS[$from] ?? [], true);
    }

    /**
     * @param  array<string, string>  $map
     * @return list<array{value: string, label: string}>
     */
    private static function options(array $map): array
    {
        $options = [];

        foreach ($map as $value => $label) {
            $options[] = ['value' => $value, 'label' => $label];
        }

        return $options;
    }
}
