<?php

namespace App\Modules\TransactionModules\v1\StockJournalEntry\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\StockJournalEntry\Facades\StockJournalEntryFacade;
use App\Modules\TransactionModules\v1\StockJournalEntry\Requests\StockJournalEntryRequest;
use App\Modules\TransactionModules\v1\StockJournalEntry\Resources\StockJournalEntryCollection;
use App\Modules\TransactionModules\v1\StockJournalEntry\Resources\StockJournalEntryResource;
use App\Traits\ApiResponseTrait;

class StockJournalEntryController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = StockJournalEntryFacade::getAll();

        return new StockJournalEntryCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = StockJournalEntryFacade::getById($id);

        return new StockJournalEntryResource($data);
    }

    public function store(StockJournalEntryRequest $request): SuccessResource
    {
        $data = StockJournalEntryFacade::store($request->validated());

        return new StockJournalEntryResource($data, $messages = 'StockJournalEntry created successfully');
    }

    public function update(StockJournalEntryRequest $request, string $id): SuccessResource
    {
        $data = StockJournalEntryFacade::update($request->validated(), $id);

        return new StockJournalEntryResource($data, $messages = 'StockJournalEntry updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = StockJournalEntryFacade::delete($id);

        return new SuccessResource(null, $result ? 'StockJournalEntry deleted successfully' : 'StockJournalEntry not found', $result ? 200 : 404);
    }
}
