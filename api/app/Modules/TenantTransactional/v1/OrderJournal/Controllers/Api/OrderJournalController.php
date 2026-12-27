<?php

namespace App\Modules\TenantTransactional\v1\OrderJournal\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantTransactional\v1\OrderJournal\Contracts\OrderJournalServiceInterface;
use App\Modules\TenantTransactional\v1\OrderJournal\Requests\OrderJournalRequest;
use App\Modules\TenantTransactional\v1\OrderJournal\Resources\OrderJournalCollection;
use App\Modules\TenantTransactional\v1\OrderJournal\Resources\OrderJournalResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class OrderJournalController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected OrderJournalServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new OrderJournalCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new OrderJournalResource($data);
    }

    public function store(OrderJournalRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new OrderJournalResource($data, $messages = 'OrderJournal created successfully');
    }

    public function update(OrderJournalRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new OrderJournalResource($data, $messages = 'OrderJournal updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'OrderJournal deleted successfully' : 'OrderJournal not found',
        ]);
    }
}
