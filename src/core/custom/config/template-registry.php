<?php

return [
    'output' => 'core/custom/packages/Main/generated/registry',
    'format' => 'all',
    'strict' => false,
    'api' => [
        'enabled' => true,
        'prefix' => 'api/template-registry',
        'middleware' => ['global'],
        'require_manager' => true,
        'access_token' => '',
        'write_enabled' => false,
        'write_access_token' => '',
        'regenerate_after_write' => true,
        'admin_prefix' => 'template-registry-admin',
    ],
];
