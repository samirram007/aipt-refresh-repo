<?php

namespace App\Modules\CentralModule\v1\Platform\Contracts;

use App\Modules\CentralModule\v1\Platform\Models\PlatformCompany;
use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;

interface PlatformCompanyServiceInterface
{
    public function createCompany(PlatformUser $admin, string $name): PlatformCompany;

    public function getCompanyProfile(int $companyId): array;

    public function updateCompanyProfile(int $companyId, array $data): array;
}
