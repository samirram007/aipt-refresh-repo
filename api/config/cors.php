<?php

return [

    /*
    | CORS for the separate frontend apps. Set CORS_ALLOWED_ORIGINS to a
    | comma-separated list of frontend origins. The local defaults cover the
    | admin (5176), web (5175) and platform (5173) dev servers.
    */

    'paths' => ['api/*', 'up'],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env(
            'CORS_ALLOWED_ORIGINS',
            'http://localhost:5173,http://localhost:5174,http://localhost:5175,http://localhost:5176,http://127.0.0.1:5173,http://127.0.0.1:5176'
        ))
    ))),

    'allowed_origins_patterns' => [
        '#^https?://.*\.demo\.localhost(:\d+)?$#',
        '#^https?://.*\.localhost(:\d+)?$#',
    ],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
