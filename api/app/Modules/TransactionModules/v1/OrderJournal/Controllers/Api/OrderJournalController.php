<?php

namespace App\Modules\TransactionModules\v1\OrderJournal\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\OrderJournal\Facades\OrderJournalFacade;
use App\Modules\TransactionModules\v1\OrderJournal\Requests\OrderJournalRequest;
use App\Modules\TransactionModules\v1\OrderJournal\Resources\OrderJournalCollection;
use App\Modules\TransactionModules\v1\OrderJournal\Resources\OrderJournalResource;
use App\Traits\ApiResponseTrait;

class OrderJournalController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = OrderJournalFacade::getAll();

        return new OrderJournalCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = OrderJournalFacade::getById($id);

        return new OrderJournalResource($data);
    }

    public function store(OrderJournalRequest $request): SuccessResource
    {
        $data = OrderJournalFacade::store($request->validated());

        return new OrderJournalResource($data, $messages = 'OrderJournal created successfully');
    }

    public function update(OrderJournalRequest $request, string $id): SuccessResource
    {
        $data = OrderJournalFacade::update($request->validated(), $id);

        return new OrderJournalResource($data, $messages = 'OrderJournal updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = OrderJournalFacade::delete($id);

        return new SuccessResource(null, $result ? 'OrderJournal deleted successfully' : 'OrderJournal not found', $result ? 200 : 404);
    }
}
