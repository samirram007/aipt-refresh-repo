<?php

namespace App\Modules\TransactionModules\v1\Distribution\Services;

use App\Modules\TransactionModules\v1\Distribution\Models\VoucherItemFulfillment;
use App\Modules\TransactionModules\v1\VoucherReference\Models\VoucherReference;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class FulfillmentService
{
    public function pending(?string $partyLedgerId = null, string $sourceCategory = 'SALES_ORDER', ?string $companyId = null): array
    {
        $categoryIds = DB::table('voucher_categories')->where('code', strtoupper($sourceCategory))->pluck('id');
        if ($categoryIds->isEmpty()) {
            return [];
        }
        $typeIds = DB::table('voucher_types')->whereIn('voucher_category_id', $categoryIds)->pluck('id');
        if ($typeIds->isEmpty()) {
            return [];
        }

        $voucherQuery = DB::table('vouchers as v')
            ->whereIn('v.voucher_type_id', $typeIds)
            ->where('v.is_cancelled', false)
            ->when($companyId, fn ($q) => $q->where('v.company_id', $companyId));

        if ($partyLedgerId) {
            $voucherQuery->whereExists(function ($q) use ($partyLedgerId) {
                $q->select(DB::raw(1))
                    ->from('voucher_entries as ve')
                    ->whereColumn('ve.voucher_id', 'v.id')
                    ->where('ve.account_ledger_id', $partyLedgerId);
            });
        }

        $vouchers = $voucherQuery->get();
        $result = [];

        foreach ($vouchers as $voucher) {
            if (! $voucher->stock_journal_id) {
                continue;
            }
            $ordered = DB::table('stock_journal_entries')
                ->where('stock_journal_id', $voucher->stock_journal_id)
                ->select('stock_item_id', DB::raw('SUM(COALESCE(billing_quantity, actual_quantity, 0)) as ordered_qty'))
                ->groupBy('stock_item_id')
                ->get();

            $fulfilled = DB::table('voucher_item_fulfillments')
                ->where('source_voucher_id', $voucher->id)
                ->select('stock_item_id', DB::raw('SUM(fulfilled_qty) as fulfilled_qty'))
                ->groupBy('stock_item_id')
                ->pluck('fulfilled_qty', 'stock_item_id');

            foreach ($ordered as $row) {
                $done = (float) ($fulfilled[$row->stock_item_id] ?? 0);
                $remaining = round((float) $row->ordered_qty - $done, 4);
                if ($remaining > 0) {
                    $result[] = [
                        'sourceVoucherId' => $voucher->id,
                        'voucherNo' => $voucher->voucher_no,
                        'voucherDate' => $voucher->voucher_date,
                        'stockItemId' => $row->stock_item_id,
                        'orderedQty' => (float) $row->ordered_qty,
                        'fulfilledQty' => $done,
                        'remainingQty' => $remaining,
                    ];
                }
            }
        }

        return $result;
    }

    public function recordFulfillment(string $sourceVoucherId, string $targetVoucherId, array $items, string $referenceType = 'SALES_ORDER'): array
    {
        if ($items === []) {
            throw new RuntimeException('Fulfillment items are required.');
        }

        return DB::transaction(function () use ($sourceVoucherId, $targetVoucherId, $items, $referenceType) {
            $created = [];
            foreach ($items as $item) {
                $stockItemId = $item['stockItemId'] ?? $item['stock_item_id'] ?? null;
                $qty = (float) ($item['fulfilledQty'] ?? $item['fulfilled_qty'] ?? $item['quantity'] ?? 0);
                if (! $stockItemId || $qty <= 0) {
                    continue;
                }
                $fulfillment = VoucherItemFulfillment::query()->create([
                    'source_voucher_id' => $sourceVoucherId,
                    'target_voucher_id' => $targetVoucherId,
                    'stock_item_id' => $stockItemId,
                    'fulfilled_qty' => $qty,
                ]);
                $created[] = $fulfillment->toArray();
            }

            $exists = DB::table('voucher_references')
                ->where('voucher_id', $targetVoucherId)
                ->where('ref_voucher_id', $sourceVoucherId)
                ->where('type', $referenceType)
                ->exists();

            if (! $exists) {
                VoucherReference::query()->create([
                    'voucher_id' => $targetVoucherId,
                    'ref_voucher_id' => $sourceVoucherId,
                    'type' => $referenceType,
                    'referenced_voucher_id' => $sourceVoucherId,
                    'reference_type' => $referenceType,
                ]);
            }

            return $created;
        });
    }
}
