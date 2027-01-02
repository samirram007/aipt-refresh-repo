<?php

namespace App\Modules\BaseModules\v1\UserFiscalYear\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\UserFiscalYear\Facades\UserFiscalYearFacade;
use App\Modules\BaseModules\v1\UserFiscalYear\Requests\ReportingPeriodRequest;
use App\Modules\BaseModules\v1\UserFiscalYear\Requests\UserFiscalYearRequest;
use App\Modules\BaseModules\v1\UserFiscalYear\Resources\UserFiscalYearCollection;
use App\Modules\BaseModules\v1\UserFiscalYear\Resources\UserFiscalYearResource;
use App\Traits\ApiResponseTrait;

class UserFiscalYearController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = UserFiscalYearFacade::getAll();

        return new UserFiscalYearCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = UserFiscalYearFacade::getById($id);

        return new UserFiscalYearResource($data);
    }

    public function store(UserFiscalYearRequest $request): SuccessResource
    {
        $data = $request->validated();
        $data['user_id'] = $data['user_id'] ?? auth()->id();
        $userFiscalYear = UserFiscalYearFacade::getAll()->where('user_id', $data['user_id'])->first();
        if ($userFiscalYear) {
            $data = UserFiscalYearFacade::update($data, $userFiscalYear->id);

            return new UserFiscalYearResource($data, $messages = 'UserFiscalYear updated successfully');
        }
        $data = UserFiscalYearFacade::store($data);

        return new UserFiscalYearResource($data, $messages = 'UserFiscalYear created successfully');
    }

    public function update(UserFiscalYearRequest $request, string $id): SuccessResource
    {
        $data = $request->validated();
        if (array_key_exists('user_id', $data) && empty($data['user_id'])) {
            unset($data['user_id']);
        }
        $data = UserFiscalYearFacade::update($data, $id);

        return new UserFiscalYearResource($data, $messages = 'UserFiscalYear updated successfully');
    }

    public function saveReportingPeriod(ReportingPeriodRequest $request): SuccessResource
    {
        $data = UserFiscalYearFacade::saveReportingPeriod($request->validated());

        return new UserFiscalYearResource($data, $messages = 'Reporting period saved successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = UserFiscalYearFacade::delete($id);

        return new SuccessResource(null, $result ? 'UserFiscalYear deleted successfully' : 'UserFiscalYear not found', $result ? 200 : 404);
    }
}
