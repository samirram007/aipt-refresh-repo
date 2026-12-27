<?php

namespace App\Modules\TenantTransactional\v1\StockJournalEntry\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantTransactional\v1\StockJournalEntry\Contracts\StockJournalEntryServiceInterface;
use App\Modules\TenantTransactional\v1\StockJournalEntry\Requests\StockJournalEntryRequest;
use App\Modules\TenantTransactional\v1\StockJournalEntry\Resources\StockJournalEntryCollection;
use App\Modules\TenantTransactional\v1\StockJournalEntry\Resources\StockJournalEntryResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class StockJournalEntryController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected StockJournalEntryServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new StockJournalEntryCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new StockJournalEntryResource($data);
    }

    public function store(StockJournalEntryRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new StockJournalEntryResource($data, $messages = 'StockJournalEntry created successfully');
    }

    public function update(StockJournalEntryRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new StockJournalEntryResource($data, $messages = 'StockJournalEntry updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'StockJournalEntry deleted successfully' : 'StockJournalEntry not found',
        ]);
    }
}
