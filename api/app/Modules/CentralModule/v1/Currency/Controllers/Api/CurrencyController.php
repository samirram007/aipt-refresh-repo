<?php

namespace App\Modules\CentralModule\v1\Currency\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Currency\Facades\CurrencyFacade;
use App\Modules\CentralModule\v1\Currency\Requests\CurrencyRequest;
use App\Modules\CentralModule\v1\Currency\Resources\CurrencyCollection;
use App\Modules\CentralModule\v1\Currency\Resources\CurrencyResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class CurrencyController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $data = CurrencyFacade::getAll();

        return (new CurrencyCollection($data))->response();
    }

    public function show(string $id): SuccessResource
    {
        $data = CurrencyFacade::getById($id);

        return new CurrencyResource($data, $messages = 'Currency retrieved successfully');

    }

    public function store(CurrencyRequest $request): SuccessResource
    {
        $data = CurrencyFacade::store($request->validated());

        return new CurrencyResource($data, $messages = 'Currency created successfully');

    }

    public function update(CurrencyRequest $request, string $id): SuccessResource
    {
        $data = CurrencyFacade::update($request->validated(), $id);

        return new CurrencyResource($data, $messages = 'Currency updated successfully');

    }

    public function destroy(string $id): SuccessResource
    {
        $result = CurrencyFacade::delete($id);

        return new SuccessResource(null, $result ? 'Currency deleted successfully' : 'Currency not found', $result ? 200 : 404);
    }
}
