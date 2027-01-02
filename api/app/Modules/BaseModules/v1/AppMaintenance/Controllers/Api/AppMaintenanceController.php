<?php

namespace App\Modules\BaseModules\v1\AppMaintenance\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SuccessCollection;
use App\Http\Resources\SuccessResource;
use App\Modules\BaseModules\v1\AppMaintenance\Facades\AppMaintenanceFacade;
use App\Modules\BaseModules\v1\AppMaintenance\Requests\AppMaintenanceRequest;
use App\Modules\BaseModules\v1\AppMaintenance\Resources\AppMaintenanceCollection;
use App\Modules\BaseModules\v1\AppMaintenance\Resources\AppMaintenanceResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Artisan;

class AppMaintenanceController extends Controller
{
    use ApiResponseTrait;

    /**
     * @OA\Post(
     *     path="/api/swagger_generate",
     *     tags={"AppMaintenance"},
     *     summary="Generate Swagger Documentation",
     *
     *     @OA\Response(
     *         response=201,
     *         description="Swagger generated successfully",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="Swagger generated successfully"), )
     *     ),
     *
     *     @OA\Response(
     *         response=400,
     *         description="Validation error",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *          )
     *  ),
     * )
     */
    public function swaggerGenerate(): SuccessResource
    {
        Artisan::call('l5-swagger:generate');

        return new SuccessResource(null, 'Swagger generated successfully.', 201);
    }

    /**
     * @OA\Get(
     *     path="/api/app_maintenance",
     *     tags={"AppMaintenance"},
     *     summary="Get all AppMaintenance",
     *
     *     @OA\Response(
     *         response=200,
     *         description="AppMaintenance retrieved successfully",
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="AppMaintenance not found",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="message", type="string", example="AppMaintenance not found"),
     *         )
     *     )
     * )
     */
    public function index(): SuccessCollection
    {
        $data = AppMaintenanceFacade::getAll();

        return new AppMaintenanceCollection($data);
    }

    public function show(string $id): SuccessResource
    {
        $data = AppMaintenanceFacade::getById($id);

        return new AppMaintenanceResource($data);
    }

    public function store(AppMaintenanceRequest $request): SuccessResource
    {
        $data = AppMaintenanceFacade::store($request->validated());

        return new AppMaintenanceResource($data, $messages = 'AppMaintenance created successfully');
    }

    public function update(AppMaintenanceRequest $request, string $id): SuccessResource
    {
        $data = AppMaintenanceFacade::update($request->validated(), $id);

        return new AppMaintenanceResource($data, $messages = 'AppMaintenance updated successfully');
    }

    public function destroy(string $id): SuccessResource
    {
        AppMaintenanceFacade::delete($id);

        return new AppMaintenanceResource(null, $messages = 'AppMaintenance updated successfully');
    }
}
