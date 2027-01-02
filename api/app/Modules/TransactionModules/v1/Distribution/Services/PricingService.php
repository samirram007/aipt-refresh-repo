<?php

namespace App\Modules\TransactionModules\v1\Distribution\Services;

use App\Modules\TransactionModules\v1\Distribution\Contracts\DistributionServiceInterface;
use App\Modules\TransactionModules\v1\Distribution\Models\PartyDistributionProfile;
use App\Modules\TransactionModules\v1\Distribution\Models\PriceList;
use App\Modules\TransactionModules\v1\Distribution\Models\PriceListItem;
use App\Modules\TransactionModules\v1\Distribution\Models\TradeScheme;
use App\Modules\TransactionModules\v1\Distribution\Models\TradeSchemeRule;
use Carbon\Carbon;

class PricingService implements DistributionServiceInterface
{
    public function calculateLine(array $input): array
    {
        $partyLedgerId = $input['partyLedgerId'] ?? $input['party_ledger_id'] ?? null;
        $stockItemId = $input['stockItemId'] ?? $input['stock_item_id'] ?? null;
        $billedQty = round((float) ($input['billedQty'] ?? $input['billed_qty'] ?? $input['quantity'] ?? 0), 4);
        $voucherDate = Carbon::parse($input['voucherDate'] ?? $input['voucher_date'] ?? now()->toDateString());
        $territoryId = $input['territoryId'] ?? $input['territory_id'] ?? null;

        $profile = $partyLedgerId
            ? PartyDistributionProfile::query()->where('account_ledger_id', $partyLedgerId)->first()
            : null;

        $priceListId = $profile?->price_list_id;
        $territoryId = $territoryId ?: $profile?->territory_id;

        $rate = 0.0;
        $discountPercent = 0.0;
        $discountAmount = 0.0;
        $matchedListId = $priceListId;

        if ($priceListId) {
            $list = PriceList::query()->find($priceListId);
            if ($list && $list->effective_from->toDateString() > $voucherDate->toDateString()) {
                $previous = PriceList::query()
                    ->where('name', $list->name)
                    ->whereDate('effective_from', '<=', $voucherDate->toDateString())
                    ->orderByDesc('effective_from')
                    ->first();
                if ($previous) {
                    $list = $previous;
                    $matchedListId = $previous->id;
                } else {
                    $list = null;
                }
            }

            if ($list && $stockItemId) {
                $item = PriceListItem::query()
                    ->where('price_list_id', $list->id)
                    ->where('stock_item_id', $stockItemId)
                    ->where('min_qty', '<=', $billedQty)
                    ->where(function ($q) use ($billedQty) {
                        $q->whereNull('max_qty')->orWhere('max_qty', '>=', $billedQty);
                    })
                    ->orderByDesc('min_qty')
                    ->first();

                if ($item) {
                    $rate = (float) $item->rate;
                    $discountPercent = (float) $item->discount_percent;
                }
            }
        }

        $freeQty = 0.0;
        $appliedSchemeId = null;

        if ($stockItemId) {
            $schemeQuery = TradeScheme::query()
                ->where('is_active', true)
                ->whereDate('valid_from', '<=', $voucherDate->toDateString())
                ->whereDate('valid_to', '>=', $voucherDate->toDateString())
                ->where(function ($q) use ($matchedListId) {
                    $q->whereNull('price_list_id');
                    if ($matchedListId) {
                        $q->orWhere('price_list_id', $matchedListId);
                    }
                })
                ->where(function ($q) use ($territoryId) {
                    $q->whereNull('territory_id');
                    if ($territoryId) {
                        $q->orWhere('territory_id', $territoryId);
                    }
                })
                ->orderByRaw('CASE WHEN price_list_id IS NULL THEN 1 ELSE 0 END')
                ->orderByRaw('CASE WHEN territory_id IS NULL THEN 1 ELSE 0 END');

            foreach ($schemeQuery->get() as $scheme) {
                $rule = TradeSchemeRule::query()
                    ->where('scheme_id', $scheme->id)
                    ->where('trigger_item_id', $stockItemId)
                    ->where('min_qty', '<=', $billedQty)
                    ->orderByDesc('min_qty')
                    ->first();
                if (! $rule) {
                    continue;
                }

                $appliedSchemeId = $scheme->id;
                $type = strtoupper((string) $scheme->scheme_type);
                if ($type === 'BUY_X_GET_Y_FREE') {
                    $multiplier = (float) $rule->min_qty > 0 ? floor($billedQty / (float) $rule->min_qty) : 1;
                    $freeQty = round($multiplier * (float) $rule->free_qty, 4);
                } elseif ($type === 'SLAB_DISCOUNT_PERCENT') {
                    $discountPercent = (float) $rule->discount_percent;
                } elseif ($type === 'FLAT_AMOUNT_OFF') {
                    $discountAmount = (float) $rule->discount_amount;
                }
                break;
            }
        }

        $discountAmount = round($discountAmount + ($rate * $billedQty * $discountPercent / 100), 2);

        return [
            'rate' => round($rate, 2),
            'discountPercent' => round($discountPercent, 2),
            'discountAmount' => $discountAmount,
            'billedQty' => $billedQty,
            'freeQty' => $freeQty,
            'actualQty' => round($billedQty + $freeQty, 4),
            'appliedSchemeId' => $appliedSchemeId,
            'priceListId' => $matchedListId,
        ];
    }
}
