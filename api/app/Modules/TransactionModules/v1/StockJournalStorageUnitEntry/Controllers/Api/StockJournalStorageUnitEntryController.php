<?php

namespace App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Facades\StockJournalStorageUnitEntryFacade;
use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Requests\StockJournalStorageUnitEntryRequest;
use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Resources\StockJournalStorageUnitEntryCollection;
use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Resources\StockJournalStorageUnitEntryResource;
use App\Traits\ApiResponseTrait;

class StockJournalStorageUnitEntryController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = StockJournalStorageUnitEntryFacade::getAll();

        return new StockJournalStorageUnitEntryCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = StockJournalStorageUnitEntryFacade::getById($id);

        return new StockJournalStorageUnitEntryResource($data);
    }

    public function store(StockJournalStorageUnitEntryRequest $request): SuccessResource
    {
        $data = StockJournalStorageUnitEntryFacade::store($request->validated());

        return new StockJournalStorageUnitEntryResource($data, $messages = 'StockJournalStorageUnitEntry created successfully');
    }

    public function update(StockJournalStorageUnitEntryRequest $request, string $id): SuccessResource
    {
        $data = StockJournalStorageUnitEntryFacade::update($request->validated(), $id);

        return new StockJournalStorageUnitEntryResource($data, $messages = 'StockJournalStorageUnitEntry updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = StockJournalStorageUnitEntryFacade::delete($id);

        return new SuccessResource(null, $result ? 'StockJournalStorageUnitEntry deleted successfully' : 'StockJournalStorageUnitEntry not found', $result ? 200 : 404);
    }
}
