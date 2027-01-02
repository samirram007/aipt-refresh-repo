<?php

namespace App\Modules\CentralModule\v1\Country\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Country\Facades\CountryFacade;
use App\Modules\CentralModule\v1\Country\Requests\CountryRequest;
use App\Modules\CentralModule\v1\Country\Resources\CountryCollection;
use App\Modules\CentralModule\v1\Country\Resources\CountryResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class CountryController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $data = CountryFacade::getAll();

        return (new CountryCollection($data))->response();
    }

    public function show(string $id): SuccessResource
    {
        $data = CountryFacade::getById($id);

        return new CountryResource($data, $messages = 'Country retrieved successfully');

    }

    public function store(CountryRequest $request): SuccessResource
    {
        $data = CountryFacade::store($request->validated());

        return new CountryResource($data, $messages = 'Country created successfully');

    }

    public function update(CountryRequest $request, string $id): SuccessResource
    {
        $data = CountryFacade::update($request->validated(), $id);

        return new CountryResource($data, $messages = 'Country updated successfully');

    }

    public function destroy(string $id): SuccessResource
    {
        $result = CountryFacade::delete($id);

        return new SuccessResource(null, $result ? 'Country deleted successfully' : 'Country not found', $result ? 200 : 404);
    }
}
