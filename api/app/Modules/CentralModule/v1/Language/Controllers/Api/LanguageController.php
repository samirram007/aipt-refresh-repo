<?php

namespace App\Modules\CentralModule\v1\Language\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessResource;
use App\Modules\CentralModule\v1\Language\Facades\LanguageFacade;
use App\Modules\CentralModule\v1\Language\Requests\LanguageRequest;
use App\Modules\CentralModule\v1\Language\Resources\LanguageCollection;
use App\Modules\CentralModule\v1\Language\Resources\LanguageResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class LanguageController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $data = LanguageFacade::getAll();

        return (new LanguageCollection($data))->response();
    }

    public function show(string $id): JsonResponse
    {
        $data = LanguageFacade::getById($id);

        return $this->resourceResponse(
            new LanguageResource($data),
            'Language retrieved successfully'
        );
    }

    public function store(LanguageRequest $request): JsonResponse
    {
        $data = LanguageFacade::store($request->validated());

        return $this->resourceResponse(
            new LanguageResource($data),
            'Language created successfully',
            201
        );
    }

    public function update(LanguageRequest $request, string $id): JsonResponse
    {
        $data = LanguageFacade::update($request->validated(), $id);

        return $this->resourceResponse(
            new LanguageResource($data),
            'Language updated successfully'
        );
    }

    public function destroy(string $id): SuccessResource
    {
        $result = LanguageFacade::delete($id);

        return new SuccessResource(null, $result ? 'Language deleted successfully' : 'Language not found', $result ? 200 : 404);
    }
}
