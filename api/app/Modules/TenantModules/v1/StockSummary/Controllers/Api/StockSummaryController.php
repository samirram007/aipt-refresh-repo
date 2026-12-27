<?php

namespace App\Modules\TenantModules\v1\StockSummary\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantModules\v1\StockSummary\Contracts\StockSummaryServiceInterface;
use App\Modules\TenantModules\v1\StockSummary\Requests\StockSummaryRequest;
use App\Modules\TenantModules\v1\StockSummary\Resources\StockInHandCollection;
use App\Modules\TenantModules\v1\StockSummary\Resources\StockInHandItemWiseResource;
use App\Modules\TenantModules\v1\StockSummary\Resources\StockInHandStorageUnitWiseResource;
use App\Modules\TenantModules\v1\StockSummary\Resources\StockInHandVoucherWiseResource;
use App\Modules\TenantModules\v1\StockSummary\Resources\StockInHandZoneWiseResource;
use App\Modules\TenantModules\v1\StockSummary\Resources\StockSummaryResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StockSummaryController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected StockSummaryServiceInterface $service) {}

    public function stock_in_hand(): StockInHandCollection
    {
        $data = $this->service->stockInHand();

        // dd($data);
        return new StockInHandCollection($data);
    }

    public function stock_in_hand_item_wise(): AnonymousResourceCollection|array
    {
        $data = $this->service->stock_in_hand_item_wise();

        return StockInHandItemWiseResource::collection($data);
    }

    public function stock_in_hand_zone_wise(): AnonymousResourceCollection|array
    {
        $data = $this->service->stock_in_hand_zone_wise();

        // dd($data);
        return StockInHandZoneWiseResource::collection($data);
    }

    public function stock_in_hand_storage_unit_wise(): AnonymousResourceCollection|array
    {
        $data = $this->service->stock_in_hand_storage_unit_wise();

        // dd($data);
        return StockInHandStorageUnitWiseResource::collection($data);
    }

    public function stock_in_hand_voucher_wise(): AnonymousResourceCollection|array
    {
        $data = $this->service->stock_in_hand_voucher_wise();

        // dd($data);
        return StockInHandVoucherWiseResource::collection($data);
    }

    public function net_stock(StockSummaryRequest $request): SuccessResource
    {
        $data = $this->service->netStock($request->validated());

        return new StockSummaryResource($data);
    }

    public function purchase_order_outstanding(): SuccessResource
    {
        $data = $this->service->purchaseOrderOutstanding();

        return new StockSummaryResource($data);
    }

    public function saleble_stock(): SuccessResource
    {
        $data = $this->service->salebleStock();

        return new StockSummaryResource($data);
    }

    public function sales_order_outstanding(): SuccessResource
    {
        $data = $this->service->salesOrderOutstanding();

        return new StockSummaryResource($data);
    }
}
