<?php

namespace App\Modules\TenantTransactional\v1\AccountingPeriod\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\TenantTransactional\v1\AccountingPeriod\Contracts\AccountingPeriodServiceInterface;
use App\Modules\TenantTransactional\v1\AccountingPeriod\Requests\AccountingPeriodRequest;
use App\Modules\TenantTransactional\v1\AccountingPeriod\Resources\AccountingPeriodCollection;
use App\Modules\TenantTransactional\v1\AccountingPeriod\Resources\AccountingPeriodResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class AccountingPeriodController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected AccountingPeriodServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new AccountingPeriodCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new AccountingPeriodResource($data);
    }

    public function store(AccountingPeriodRequest $request): SuccessResource
    {
        $data = $this->service->store($request->validated());

        return new AccountingPeriodResource($data, $messages = 'AccountingPeriod created successfully');
    }

    public function update(AccountingPeriodRequest $request, string $id): SuccessResource
    {
        $data = $this->service->update($request->validated(), $id);

        return new AccountingPeriodResource($data, $messages = 'AccountingPeriod updated successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'AccountingPeriod deleted successfully' : 'AccountingPeriod not found',
        ]);
    }
}
