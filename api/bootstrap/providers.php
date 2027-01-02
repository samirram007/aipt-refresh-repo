<?php

use App\Modules\BaseModules\v1\Auth\Providers\AuthServiceProvider;
use App\Modules\BaseModules\v1\VoucherConfig\Providers\VoucherConfigServiceProvider;
use App\Modules\CentralModule\v1\Platform\Providers\PlatformServiceProvider;
use App\Modules\CRMModule\v1\CRM\Providers\CRMServiceProvider;
use App\Modules\TransactionModules\v1\ERP\Providers\ERPServiceProvider;
use App\Modules\TransactionModules\v1\Integrations\Providers\IntegrationServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\AuditServiceProvider;
use App\Providers\ModuleServiceLoader;

return [
    AppServiceProvider::class,
    AuditServiceProvider::class,
    ModuleServiceLoader::class,
    AuthServiceProvider::class,
    VoucherConfigServiceProvider::class,
    CRMServiceProvider::class,
    ERPServiceProvider::class,
    IntegrationServiceProvider::class,
    PlatformServiceProvider::class,
];
