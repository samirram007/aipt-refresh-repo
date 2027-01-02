<?php

namespace App\Modules\TransactionModules\v1\StockJournal\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\StockJournal\Facades\StockJournalFacade;
use App\Modules\TransactionModules\v1\StockJournal\Requests\StockJournalRequest;
use App\Modules\TransactionModules\v1\StockJournal\Resources\StockJournalCollection;
use App\Modules\TransactionModules\v1\StockJournal\Resources\StockJournalResource;
use App\Traits\ApiResponseTrait;

class StockJournalController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = StockJournalFacade::getAll();

        return new StockJournalCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = StockJournalFacade::getById($id);

        return new StockJournalResource($data);
    }

    public function store(StockJournalRequest $request): SuccessResource
    {
        $data = StockJournalFacade::store($request->validated());

        return new StockJournalResource($data, $messages = 'StockJournal created successfully');
    }

    public function update(StockJournalRequest $request, string $id): SuccessResource
    {
        $data = StockJournalFacade::update($request->validated(), $id);

        return new StockJournalResource($data, $messages = 'StockJournal updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = StockJournalFacade::delete($id);

        return new SuccessResource(null, $result ? 'StockJournal deleted successfully' : 'StockJournal not found', $result ? 200 : 404);
    }
}
