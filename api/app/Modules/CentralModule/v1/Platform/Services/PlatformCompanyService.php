<?php

namespace App\Modules\CentralModule\v1\Platform\Services;

use App\Modules\CentralModule\v1\Platform\Contracts\PlatformCompanyServiceInterface;
use App\Modules\CentralModule\v1\Platform\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;

class PlatformCompanyService implements PlatformCompanyServiceInterface
{
    public function createCompany(PlatformUser $admin, string $name): PlatformCompany
    {
        return PlatformCompany::query()->create([
            'name' => $name,
            'created_by' => $admin->id,
        ]);
    }

    public function getCompanyProfile(int $companyId): array
    {
        $company = PlatformCompany::findOrFail($companyId);

        return $company->toArray();
    }

    public function updateCompanyProfile(int $companyId, array $data): array
    {
        $company = PlatformCompany::findOrFail($companyId);
        $company->update($data);

        return $company->toArray();
    }
}
