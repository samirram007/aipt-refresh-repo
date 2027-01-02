<?php

namespace App\Modules\TransactionModules\v1\OrderStockJournal\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\OrderStockJournal\Facades\OrderStockJournalFacade;
use App\Modules\TransactionModules\v1\OrderStockJournal\Requests\OrderStockJournalRequest;
use App\Modules\TransactionModules\v1\OrderStockJournal\Resources\OrderStockJournalCollection;
use App\Modules\TransactionModules\v1\OrderStockJournal\Resources\OrderStockJournalResource;
use App\Traits\ApiResponseTrait;

class OrderStockJournalController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = OrderStockJournalFacade::getAll();

        return new OrderStockJournalCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = OrderStockJournalFacade::getById($id);

        return new OrderStockJournalResource($data);
    }

    public function store(OrderStockJournalRequest $request): SuccessResource
    {
        $data = OrderStockJournalFacade::store($request->validated());

        return new OrderStockJournalResource($data, $messages = 'OrderStockJournal created successfully');
    }

    public function update(OrderStockJournalRequest $request, string $id): SuccessResource
    {
        $data = OrderStockJournalFacade::update($request->validated(), $id);

        return new OrderStockJournalResource($data, $messages = 'OrderStockJournal updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = OrderStockJournalFacade::delete($id);

        return new SuccessResource(null, $result ? 'OrderStockJournal deleted successfully' : 'OrderStockJournal not found', $result ? 200 : 404);
    }
}
