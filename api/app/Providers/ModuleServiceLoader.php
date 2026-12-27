<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ModuleServiceLoader extends ServiceProvider
{
    /**
     * Register every ported v1 module provider. Core modules listed in
     * bootstrap/providers.php are skipped to avoid double registration.
     */
    public function register(): void
    {
        $categories = ['CentralModule', 'CRMModule', 'TenantModules', 'TenantTransactional'];

        foreach ($categories as $category) {
            $moduleBasePath = app_path("Modules/{$category}/v1");
            $directories = glob("{$moduleBasePath}/*", GLOB_ONLYDIR) ?: [];

            $core = ['Auth', 'CRM', 'ERP', 'Integrations', 'Platform'];

            foreach ($directories as $modulePath) {
                $module = basename($modulePath);

                // Skip core modules registered in bootstrap/providers.php
                if (in_array($module, $core, true)) {
                    continue;
                }

                $providerClass = "App\\Modules\\{$category}\\v1\\{$module}\\Providers\\{$module}ServiceProvider";

                if (class_exists($providerClass)) {
                    $this->app->register($providerClass);
                }
            }
        }
    }
}
