<?php

namespace App\Modules\BaseModules\v1\StockItemBatch\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\StockItemBatch\Facades\StockItemBatchFacade;
use App\Modules\BaseModules\v1\StockItemBatch\Requests\StockItemBatchRequest;
use App\Modules\BaseModules\v1\StockItemBatch\Resources\StockItemBatchCollection;
use App\Modules\BaseModules\v1\StockItemBatch\Resources\StockItemBatchResource;
use App\Traits\ApiResponseTrait;

class StockItemBatchController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = StockItemBatchFacade::getAll();

        return new StockItemBatchCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = StockItemBatchFacade::getById($id);

        return new StockItemBatchResource($data);
    }

    public function store(StockItemBatchRequest $request): SuccessResource
    {
        $data = StockItemBatchFacade::store($request->validated());

        return new StockItemBatchResource($data, $messages = 'StockItemBatch created successfully');
    }

    public function update(StockItemBatchRequest $request, string $id): SuccessResource
    {
        $data = StockItemBatchFacade::update($request->validated(), $id);

        return new StockItemBatchResource($data, $messages = 'StockItemBatch updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = StockItemBatchFacade::delete($id);

        return new SuccessResource(null, $result ? 'StockItemBatch deleted successfully' : 'StockItemBatch not found', $result ? 200 : 404);
    }
}
