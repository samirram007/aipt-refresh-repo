<?php

namespace App\Modules\BaseModules\v1\FiscalYear\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\FiscalYear\Facades\FiscalYearFacade;
use App\Modules\BaseModules\v1\FiscalYear\Requests\FiscalYearRequest;
use App\Modules\BaseModules\v1\FiscalYear\Resources\FiscalYearCollection;
use App\Modules\BaseModules\v1\FiscalYear\Resources\FiscalYearResource;
use App\Traits\ApiResponseTrait;

class FiscalYearController extends Controller
{
    use ApiResponseTrait;

    public function index(): SuccessCollection
    {
        $data = FiscalYearFacade::getAll();
        $resource = new FiscalYearCollection($data);

        // dd($resource);
        return $resource;
    }

    public function show(string $id): SuccessResource
    {
        $data = FiscalYearFacade::getById($id);

        return new FiscalYearResource($data);
    }

    public function store(FiscalYearRequest $request): SuccessResource
    {
        $data = FiscalYearFacade::store($request->validated());

        return new FiscalYearResource($data, $messages = 'FiscalYear created successfully');
    }

    public function update(FiscalYearRequest $request, string $id): SuccessResource
    {
        $data = FiscalYearFacade::update($request->validated(), $id);

        return new FiscalYearResource($data, $messages = 'FiscalYear updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        $result = FiscalYearFacade::delete($id);

        return new SuccessResource(null, $result ? 'FiscalYear deleted successfully' : 'FiscalYear not found', $result ? 200 : 404);
    }
}
