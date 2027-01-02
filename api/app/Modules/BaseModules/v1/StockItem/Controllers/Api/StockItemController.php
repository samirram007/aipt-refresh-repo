<?php

namespace App\Modules\BaseModules\v1\StockItem\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\StockItem\Facades\StockItemFacade;
use App\Modules\BaseModules\v1\StockItem\Requests\StockItemRequest;
use App\Modules\BaseModules\v1\StockItem\Resources\StockItemCollection;
use App\Modules\BaseModules\v1\StockItem\Resources\StockItemResource;
use App\Traits\ApiResponseTrait;

class StockItemController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = StockItemFacade::getAll();

        return new StockItemCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = StockItemFacade::getById($id);

        return new StockItemResource($data);
    }

    public function store(StockItemRequest $request): SuccessResource
    {
        $data = StockItemFacade::store($request->validated());

        return new StockItemResource($data, $messages = 'StockItem created successfully');
    }

    public function update(StockItemRequest $request, string $id): SuccessResource
    {
        $data = StockItemFacade::update($request->validated(), $id);

        return new StockItemResource($data, $messages = 'StockItem updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = StockItemFacade::delete($id);

        return new SuccessResource(null, $result ? 'StockItem deleted successfully' : 'StockItem not found', $result ? 200 : 404);
    }

    public function purchasable_stock_items(): SuccessCollection
    {
        $data = StockItemFacade::getPurchasableStockItems();

        return new StockItemCollection($data);
    }
}
