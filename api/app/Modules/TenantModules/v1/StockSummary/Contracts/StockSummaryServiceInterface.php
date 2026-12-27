<?php

namespace App\Modules\TenantModules\v1\StockSummary\Contracts;

use App\Modules\TenantModules\v1\StockSummary\Models\StockSummary;

interface StockSummaryServiceInterface
{
    public function stockInHand(): array;

    public function stock_in_hand_item_wise(): array;

    public function stock_in_hand_storage_unit_wise(): array;

    public function stock_in_hand_voucher_wise(): array;

    public function netStock(array $data): StockSummary;

    public function purchaseOrderOutstanding(): StockSummary;

    public function salebleStock(): StockSummary;

    public function salesOrderOutstanding(): StockSummary;
}
