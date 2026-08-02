<?php

return [
    'jwt' => [
        'secret_key' => env('JWT_SECRET_KEY', 'your-super-secret-jwt-key-change-me-in-production'),
        'expired_time' => env('JWT_EXPIRED_TIME', '3600 seconds'),
    ],
    'api' => [
        'version' => env('API_VERSION', '1.0'),
    ],
    'defaultTenantId' => env('DEFAULT_TENANT_ID', 1),
    'authEncryption' => [
        'key' => env('AUTH_ENCRYPTION_KEY', 'your-auth-encryption-key-change-me'),
    ],
];
