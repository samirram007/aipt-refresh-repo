<?php

$appUrl = (string) env('APP_URL', 'http://localhost');
$defaultHost = parse_url($appUrl, PHP_URL_HOST) ?: 'localhost';
$defaultScheme = parse_url($appUrl, PHP_URL_SCHEME) ?: 'http';

return [
    /*
    | Base domain used to build tenant subdomains (for example acme.yourdomain.com).
    | Each registered tenant also gets a primary domain record in tenant_domains.
    */
    'domain' => env('PLATFORM_DOMAIN', $defaultHost),

    'scheme' => env('PLATFORM_SCHEME', $defaultScheme),

    'tenant_database_prefix' => env('TENANT_DATABASE_PREFIX', 'tenant_'),

    'company_database_prefix' => env('COMPANY_DATABASE_PREFIX', 'company_'),

    'default_modules' => ['crm', 'erp', 'documents'],

    'module_labels' => [
        'crm' => 'CRM',
        'erp' => 'ERP',
        'documents' => 'Documents',
    ],

    /*
    | Platform admin account stored in the central (platform) database.
    | Run PlatformUserSeeder after setting email and password.
    */
    'admin' => [
        'name' => env('PLATFORM_ADMIN_NAME', 'Platform Admin'),
        'email' => env('PLATFORM_ADMIN_EMAIL'),
        'password' => env('PLATFORM_ADMIN_PASSWORD'),
    ],

    'reserved_subdomains' => ['www', 'app', 'admin', 'api', 'platform', 'mail', 'localhost'],
];
