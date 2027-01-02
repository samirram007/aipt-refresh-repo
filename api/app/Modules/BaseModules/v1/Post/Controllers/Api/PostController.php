<?php

namespace App\Modules\BaseModules\v1\Post\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\Post\Facades\PostFacade;
use App\Modules\BaseModules\v1\Post\Requests\PostRequest;
use App\Modules\BaseModules\v1\Post\Resources\PostCollection;
use App\Modules\BaseModules\v1\Post\Resources\PostResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $data = PostFacade::getAll();

        return (new PostCollection($data))->response();
    }

    public function show(string $id): JsonResponse
    {
        $data = PostFacade::getById($id);

        return $this->resourceResponse(
            new PostResource($data),
            'Post retrieved successfully'
        );
    }

    public function store(PostRequest $request): JsonResponse
    {
        $data = PostFacade::store($request->validated());

        return $this->resourceResponse(
            new PostResource($data),
            'Post created successfully',
            201
        );
    }

    public function update(PostRequest $request, string $id): JsonResponse
    {
        $data = PostFacade::update($request->validated(), $id);

        return $this->resourceResponse(
            new PostResource($data),
            'Post updated successfully'
        );
    }

    public function destroy(string $id): SuccessResource
    {
        $result = PostFacade::delete($id);

        return new SuccessResource(null, $result ? 'Post deleted successfully' : 'Post not found', $result ? 200 : 404);
    }
}
