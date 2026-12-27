<?php

namespace App\Modules\TenantTransactional\v1\StockJournal\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantTransactional\v1\StockJournal\Contracts\StockJournalServiceInterface;
use App\Modules\TenantTransactional\v1\StockJournal\Requests\StockJournalRequest;
use App\Modules\TenantTransactional\v1\StockJournal\Resources\StockJournalCollection;
use App\Modules\TenantTransactional\v1\StockJournal\Resources\StockJournalResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class StockJournalController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected StockJournalServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new StockJournalCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new StockJournalResource($data);
    }

    public function store(StockJournalRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new StockJournalResource($data, $messages = 'StockJournal created successfully');
    }

    public function update(StockJournalRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new StockJournalResource($data, $messages = 'StockJournal updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'StockJournal deleted successfully' : 'StockJournal not found',
        ]);
    }
}
