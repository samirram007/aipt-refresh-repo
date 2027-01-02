<?php

namespace App\Modules\TransactionModules\v1\Journal\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessResource;
use App\Modules\TransactionModules\v1\Journal\Facades\JournalFacade;
use App\Modules\TransactionModules\v1\Journal\Requests\JournalRequest;
use App\Modules\TransactionModules\v1\Journal\Resources\JournalCollection;
use App\Modules\TransactionModules\v1\Journal\Resources\JournalResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class JournalController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $data = JournalFacade::getAll();

        return (new JournalCollection($data))->response();
    }

    public function show(string $id): JsonResponse
    {
        $data = JournalFacade::getById($id);

        return $this->resourceResponse(
            new JournalResource($data),
            'Journal retrieved successfully'
        );
    }

    public function store(JournalRequest $request): JsonResponse
    {
        $data = JournalFacade::store($request->validated());

        return $this->resourceResponse(
            new JournalResource($data),
            'Journal created successfully',
            201
        );
    }

    public function update(JournalRequest $request, string $id): JsonResponse
    {
        $data = JournalFacade::update($request->validated(), $id);

        return $this->resourceResponse(
            new JournalResource($data),
            'Journal updated successfully'
        );
    }

    public function destroy(string $id): SuccessResource
    {
        $result = JournalFacade::delete($id);

        return new SuccessResource(null, $result ? 'Journal deleted successfully' : 'Journal not found', $result ? 200 : 404);
    }
}
