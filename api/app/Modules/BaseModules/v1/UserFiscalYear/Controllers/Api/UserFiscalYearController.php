<?php

namespace App\Modules\BaseModules\v1\UserFiscalYear\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\UserFiscalYear\Contracts\UserFiscalYearServiceInterface;
use App\Modules\BaseModules\v1\UserFiscalYear\Requests\ReportingPeriodRequest;
use App\Modules\BaseModules\v1\UserFiscalYear\Requests\UserFiscalYearRequest;
use App\Modules\BaseModules\v1\UserFiscalYear\Resources\UserFiscalYearCollection;
use App\Modules\BaseModules\v1\UserFiscalYear\Resources\UserFiscalYearResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class UserFiscalYearController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected UserFiscalYearServiceInterface $service) {}

    public function index(): SuccessCollection
    {
        $data = $this->service->getAll();

        return new UserFiscalYearCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = $this->service->getById($id);

        return new UserFiscalYearResource($data);
    }

    public function store(UserFiscalYearRequest $request): SuccessResource
    {
        $data = $request->validated();
        $data['user_id'] = $data['user_id'] ?? auth()->id();
        $userFiscalYear = $this->service->getAll()->where('user_id', $data['user_id'])->first();
        if ($userFiscalYear) {
            $data = $this->service->update($data, $userFiscalYear->id);

            return new UserFiscalYearResource($data, $messages = 'UserFiscalYear updated successfully');
        }
        $data = $this->service->store($data);

        return new UserFiscalYearResource($data, $messages = 'UserFiscalYear created successfully');
    }

    public function update(UserFiscalYearRequest $request, string $id): SuccessResource
    {
        $data = $request->validated();
        if (array_key_exists('user_id', $data) && empty($data['user_id'])) {
            unset($data['user_id']);
        }
        $data = $this->service->update($data, $id);

        return new UserFiscalYearResource($data, $messages = 'UserFiscalYear updated successfully');
    }

    public function saveReportingPeriod(ReportingPeriodRequest $request): SuccessResource
    {
        $data = $this->service->saveReportingPeriod($request->validated());

        return new UserFiscalYearResource($data, $messages = 'Reporting period saved successfully');
    }

    public function destroy(string $id): JsonResponse
    {

        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'UserFiscalYear deleted successfully' : 'UserFiscalYear not found',
        ]);
    }
}
