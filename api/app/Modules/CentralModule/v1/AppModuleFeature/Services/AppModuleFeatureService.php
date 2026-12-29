<?php

namespace App\Modules\CentralModule\v1\AppModuleFeature\Services;

use App\Modules\CentralModule\v1\AppModuleFeature\Contracts\AppModuleFeatureServiceInterface;
use App\Modules\CentralModule\v1\AppModuleFeature\Models\AppModuleFeature;
use App\Modules\CentralModule\v1\AppModuleFeature\Repositories\AppModuleFeatureRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;

class AppModuleFeatureService extends BaseService implements AppModuleFeatureServiceInterface
{
    public function __construct(AppModuleFeatureRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getById(string $id): AppModuleFeature
    {
        return $this->repository->findOrFail($id);
    }

    public function store(array $data): AppModuleFeature
    {
        return $this->repository->create($data);
    }

    public function update(array $data, string $id): AppModuleFeature
    {
        return $this->repository->update($id, $data);
    }

    public function getByRoleAndModule(int $role_id, int $module_id): Collection
    {
        return AppModuleFeature::where('app_module_id', $module_id)
            ->with([
                'module',
                'role_permissions' => function ($query) use ($role_id) {
                    $query->where('role_id', $role_id);
                },
            ])
            ->get();
    }
}
