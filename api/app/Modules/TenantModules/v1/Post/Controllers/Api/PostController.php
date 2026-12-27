<?php

namespace App\Modules\TenantModules\v1\Post\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\TenantModules\v1\Post\Contracts\PostServiceInterface;
use App\Modules\TenantModules\v1\Post\Requests\PostRequest;
use App\Modules\TenantModules\v1\Post\Resources\PostCollection;
use App\Modules\TenantModules\v1\Post\Resources\PostResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected PostServiceInterface $service) {}

    public function index(): JsonResponse
    {
        $data = $this->service->getAll();

        return (new PostCollection($data))->response();
    }

    public function show(string $id): JsonResponse
    {
        $data = $this->service->getById($id);

        return $this->resourceResponse(
            new PostResource($data),
            'Post retrieved successfully'
        );
    }

    public function store(PostRequest $request): JsonResponse
    {
        $data = $this->service->store($request->validated());

        return $this->resourceResponse(
            new PostResource($data),
            'Post created successfully',
            201
        );
    }

    public function update(PostRequest $request, string $id): JsonResponse
    {
        $data = $this->service->update($request->validated(), $id);

        return $this->resourceResponse(
            new PostResource($data),
            'Post updated successfully'
        );
    }

    public function destroy(string $id): JsonResponse
    {
        $result = $this->service->delete($id);

        return new JsonResponse([
            'status' => $result,
            'code' => 204,
            'message' => $result ? 'Post deleted successfully' : 'Post not found',
        ]);
    }
}
