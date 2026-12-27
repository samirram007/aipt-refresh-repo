<?php

namespace App\Modules\TenantTransactional\v1\OrderStockJournal\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantTransactional\v1\OrderStockJournal\Contracts\OrderStockJournalServiceInterface;
use App\Modules\TenantTransactional\v1\OrderStockJournal\Requests\OrderStockJournalRequest;
use App\Modules\TenantTransactional\v1\OrderStockJournal\Resources\OrderStockJournalCollection;
use App\Modules\TenantTransactional\v1\OrderStockJournal\Resources\OrderStockJournalResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class OrderStockJournalController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected OrderStockJournalServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new OrderStockJournalCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new OrderStockJournalResource($data);
    }

    public function store(OrderStockJournalRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new OrderStockJournalResource($data, $messages = 'OrderStockJournal created successfully');
    }

    public function update(OrderStockJournalRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new OrderStockJournalResource($data, $messages = 'OrderStockJournal updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'OrderStockJournal deleted successfully' : 'OrderStockJournal not found',
        ]);
    }
}
