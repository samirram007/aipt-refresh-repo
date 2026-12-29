<?php

namespace App\Modules\CentralModule\v1\Platform\Services;

use App\Modules\CentralModule\v1\Platform\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;

class PlatformCompanyService
{
    public function createCompany(PlatformUser $admin, string $name): PlatformCompany
    {
        return PlatformCompany::query()->create([
            'name' => $name,
            'created_by' => $admin->id,
        ]);
    }
}
