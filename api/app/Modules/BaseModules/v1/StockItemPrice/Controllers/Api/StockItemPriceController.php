<?php

namespace App\Modules\BaseModules\v1\StockItemPrice\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\StockItemPrice\Facades\StockItemPriceFacade;
use App\Modules\BaseModules\v1\StockItemPrice\Requests\StockItemPriceRequest;
use App\Modules\BaseModules\v1\StockItemPrice\Resources\StockItemPriceCollection;
use App\Modules\BaseModules\v1\StockItemPrice\Resources\StockItemPriceResource;
use App\Traits\ApiResponseTrait;

class StockItemPriceController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = StockItemPriceFacade::getAll();

        return new StockItemPriceCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = StockItemPriceFacade::getById($id);

        return new StockItemPriceResource($data);
    }

    public function store(StockItemPriceRequest $request): SuccessResource
    {
        $data = StockItemPriceFacade::store($request->validated());

        return new StockItemPriceResource($data, $messages = 'StockItemPrice created successfully');
    }

    public function update(StockItemPriceRequest $request, string $id): SuccessResource
    {
        $data = StockItemPriceFacade::update($request->validated(), $id);

        return new StockItemPriceResource($data, $messages = 'StockItemPrice updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = StockItemPriceFacade::delete($id);

        return new SuccessResource(null, $result ? 'StockItemPrice deleted successfully' : 'StockItemPrice not found', $result ? 200 : 404);
    }
}
