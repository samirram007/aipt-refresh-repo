<?php

namespace App\Modules\BaseModules\v1\StockSummary\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\StockSummary\Facades\StockSummaryFacade;
use App\Modules\BaseModules\v1\StockSummary\Requests\StockSummaryRequest;
use App\Modules\BaseModules\v1\StockSummary\Resources\StockInHandCollection;
use App\Modules\BaseModules\v1\StockSummary\Resources\StockInHandItemWiseResource;
use App\Modules\BaseModules\v1\StockSummary\Resources\StockInHandStorageUnitWiseResource;
use App\Modules\BaseModules\v1\StockSummary\Resources\StockInHandVoucherWiseResource;
use App\Modules\BaseModules\v1\StockSummary\Resources\StockInHandZoneWiseResource;
use App\Modules\BaseModules\v1\StockSummary\Resources\StockSummaryResource;

class StockSummaryController extends Controller
{
    public function stock_in_hand(): StockInHandCollection
    {
        $data = StockSummaryFacade::stockInHand();

        return new StockInHandCollection($data);
    }

    public function stock_in_hand_item_wise(): SuccessCollection
    {
        $data = StockSummaryFacade::stock_in_hand_item_wise();

        return new SuccessCollection(
            StockInHandItemWiseResource::collection($data),
            'Stock in hand item wise fetched successfully',
        );
    }

    public function stock_in_hand_zone_wise(): SuccessCollection
    {
        $data = StockSummaryFacade::stock_in_hand_zone_wise();

        return new SuccessCollection(
            StockInHandZoneWiseResource::collection($data),
            'Stock in hand zone wise fetched successfully',
        );
    }

    public function stock_in_hand_storage_unit_wise(): SuccessCollection
    {
        $data = StockSummaryFacade::stock_in_hand_storage_unit_wise();

        return new SuccessCollection(
            StockInHandStorageUnitWiseResource::collection($data),
            'Stock in hand storage unit wise fetched successfully',
        );
    }

    public function stock_in_hand_voucher_wise(): SuccessCollection
    {
        $data = StockSummaryFacade::stock_in_hand_voucher_wise();

        return new SuccessCollection(
            StockInHandVoucherWiseResource::collection($data),
            'Stock in hand voucher wise fetched successfully',
        );
    }

    public function net_stock(StockSummaryRequest $request): SuccessResource
    {
        $data = StockSummaryFacade::netStock($request->validated());

        return new StockSummaryResource($data);
    }

    public function purchase_order_outstanding(): SuccessResource
    {
        $data = StockSummaryFacade::purchaseOrderOutstanding();

        return new StockSummaryResource($data);
    }

    public function saleble_stock(): SuccessResource
    {
        $data = StockSummaryFacade::salebleStock();

        return new StockSummaryResource($data);
    }

    public function sales_order_outstanding(): SuccessResource
    {
        $data = StockSummaryFacade::salesOrderOutstanding();

        return new StockSummaryResource($data);
    }
}
