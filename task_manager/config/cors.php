<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // Allow both localhost and 127.0.0.1 (sometimes browsers treat them differently)
    'allowed_origins' => ['http://localhost:5173', 'http://127.0.0.1:5173'],

    'allowed_headers' => ['*'],

    // Enable credentials so Sanctum and cookies can work later
    'supports_credentials' => true,
];
