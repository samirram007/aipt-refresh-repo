<?php

namespace App\Modules\TransactionModules\v1\Distribution\Services;

use App\Modules\TransactionModules\v1\Distribution\Models\ItemBatch;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BatchService
{
    public function availableBatches(string $stockItemId, ?string $storageUnitId = null, ?string $asOfDate = null, bool $includeExpired = false): array
    {
        $date = $asOfDate ? Carbon::parse($asOfDate)->toDateString() : now()->toDateString();
        $batches = ItemBatch::query()
            ->where('stock_item_id', $stockItemId)
            ->where('is_active', true)
            ->get();

        $result = [];
        foreach ($batches as $batch) {
            if (! $includeExpired && $batch->expiry_date && $batch->expiry_date->toDateString() < $date) {
                continue;
            }

            $query = DB::table('stock_journal_storage_unit_entries as sue')
                ->join('stock_journal_entries as sje', 'sje.id', '=', 'sue.stock_journal_entry_id')
                ->join('stock_journals as sj', 'sj.id', '=', 'sje.stock_journal_id')
                ->join('vouchers as v', 'v.id', '=', 'sj.voucher_id')
                ->where('sue.item_batch_id', $batch->id)
                ->where('v.is_cancelled', false)
                ->whereDate('v.voucher_date', '<=', $date);

            if ($storageUnitId) {
                $query->where('sue.storage_unit_id', $storageUnitId);
            }

            $row = $query->selectRaw("COALESCE(SUM(CASE WHEN sue.movement_type = 'in' THEN sue.actual_quantity ELSE -sue.actual_quantity END), 0) as qty")->first();
            $qty = (float) ($row->qty ?? 0);
            if ($qty <= 0) {
                continue;
            }

            $result[] = [
                'itemBatchId' => $batch->id,
                'batchNo' => $batch->batch_no,
                'stockItemId' => $batch->stock_item_id,
                'mfgDate' => $batch->mfg_date?->toDateString(),
                'expiryDate' => $batch->expiry_date?->toDateString(),
                'mrp' => (float) $batch->mrp,
                'purchaseRate' => (float) $batch->purchase_rate,
                'saleRate' => (float) $batch->sale_rate,
                'availableQty' => round($qty, 4),
            ];
        }

        usort($result, function (array $a, array $b) {
            $aExp = $a['expiryDate'];
            $bExp = $b['expiryDate'];
            if ($aExp === null && $bExp === null) {
                return strcmp($a['itemBatchId'], $b['itemBatchId']);
            }
            if ($aExp === null) {
                return 1;
            }
            if ($bExp === null) {
                return -1;
            }

            return strcmp($aExp, $bExp) ?: strcmp($a['itemBatchId'], $b['itemBatchId']);
        });

        return $result;
    }

    public function autoAllocate(array $input): array
    {
        $stockItemId = $input['stockItemId'] ?? $input['stock_item_id'] ?? null;
        if (! $stockItemId) {
            throw new RuntimeException('stockItemId is required.');
        }
        $requiredQty = round((float) ($input['requiredQty'] ?? $input['required_qty'] ?? 0), 4);
        if ($requiredQty <= 0) {
            throw new RuntimeException('requiredQty must be greater than zero.');
        }

        $batches = $this->availableBatches(
            $stockItemId,
            $input['storageUnitId'] ?? $input['storage_unit_id'] ?? null,
            $input['voucherDate'] ?? $input['voucher_date'] ?? null,
            (bool) ($input['includeExpired'] ?? $input['include_expired'] ?? false),
        );

        $remaining = $requiredQty;
        $allocated = [];
        foreach ($batches as $batch) {
            if ($remaining <= 0) {
                break;
            }
            $take = min($remaining, $batch['availableQty']);
            if ($take <= 0) {
                continue;
            }
            $allocated[] = [
                'itemBatchId' => $batch['itemBatchId'],
                'batchNo' => $batch['batchNo'],
                'expiryDate' => $batch['expiryDate'],
                'allocatedQty' => round($take, 4),
            ];
            $remaining = round($remaining - $take, 4);
        }

        if ($remaining > 0.0001) {
            throw new RuntimeException('INSUFFICIENT_BATCH_STOCK: required '.$requiredQty.', short by '.$remaining);
        }

        return $allocated;
    }

    public function expiryDashboard(?string $storageUnitId = null): array
    {
        $today = now()->toDateString();
        $soon = now()->addDays(30)->toDateString();
        $items = [];
        foreach (ItemBatch::query()->where('is_active', true)->get() as $batch) {
            $available = $this->availableBatches($batch->stock_item_id, $storageUnitId, $today, true);
            $match = collect($available)->firstWhere('itemBatchId', $batch->id);
            if (! $match) {
                continue;
            }
            $expiry = $batch->expiry_date?->toDateString();
            $status = 'HEALTHY';
            if ($expiry && $expiry < $today) {
                $status = 'EXPIRED';
            } elseif ($expiry && $expiry <= $soon) {
                $status = 'EXPIRING_SOON';
            }
            $match['status'] = $status;
            $items[] = $match;
        }

        return $items;
    }
}
