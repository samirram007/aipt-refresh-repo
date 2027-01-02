<?php

namespace App\Modules\BaseModules\v1\User\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\User\Facades\UserFacade;
use App\Modules\BaseModules\v1\User\Requests\UserRequest;
use App\Modules\BaseModules\v1\User\Resources\UserCollection;
use App\Modules\BaseModules\v1\User\Resources\UserResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $data = UserFacade::getAll();

        return (new UserCollection($data))->response();
    }

    public function show(string $id): JsonResponse
    {
        $data = UserFacade::getById($id);

        return $this->resourceResponse(
            new UserResource($data),
            'User retrieved successfully'
        );
    }

    public function store(UserRequest $request): JsonResponse
    {
        $data = UserFacade::store($request->validated());

        return $this->resourceResponse(
            new UserResource($data),
            'User created successfully',
            201
        );
    }

    public function update(UserRequest $request, string $id): JsonResponse
    {
        $data = UserFacade::update($request->validated(), $id);

        return $this->resourceResponse(
            new UserResource($data),
            'User updated successfully'
        );
    }

    public function destroy(string $id): SuccessResource
    {
        $result = UserFacade::delete($id);

        return new SuccessResource(null, $result ? 'User deleted successfully' : 'User not found', $result ? 200 : 404);
    }
}
