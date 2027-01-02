<?php

$appUrl = (string) env('APP_URL', 'http://localhost');
$defaultHost = parse_url($appUrl, PHP_URL_HOST) ?: 'localhost';
$defaultScheme = parse_url($appUrl, PHP_URL_SCHEME) ?: 'http';

return [
    /*
    | Base domain used to build tenant subdomains (for example acme.yourdomain.com).
    | Each registered tenant is identified by its domain column on tenants.
    */
    'domain' => env('PLATFORM_DOMAIN', $defaultHost),

    'scheme' => env('PLATFORM_SCHEME', $defaultScheme),

    'tenant_database_prefix' => env('TENANT_DATABASE_PREFIX', 'tenant_'),

    'company_database_prefix' => env('COMPANY_DATABASE_PREFIX', 'company_'),

    'default_modules' => ['accounting', 'documents'],
    'module_labels' => [
        'accounting' => 'Accounting',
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

    /*
    | Developer account created in every company public.users table and linked
    | to the DEVELOPER role with full permissions.
    */
    'company_developer' => [
        'name' => env('COMPANY_DEVELOPER_NAME', 'Developer'),
        'email' => env('COMPANY_DEVELOPER_EMAIL', 'developer@company.local'),
        'password' => env('COMPANY_DEVELOPER_PASSWORD', 'Password123!'),
    ],

    'reserved_subdomains' => ['www', 'app', 'admin', 'api', 'platform', 'mail', 'localhost'],
];
