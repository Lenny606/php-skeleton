<?php
return [
    'name' => 'PHP Skeleton',
    'env' => getenv('APP_ENV') ?: 'local',
    'debug' => (bool) (getenv('APP_DEBUG') !== false ? filter_var(getenv('APP_DEBUG'), FILTER_VALIDATE_BOOLEAN) : true),
    'timezone' => getenv('APP_TZ') ?: 'UTC',

    'logging' => [
        'path' => 'logs/app.log',
        // Levels: debug < info < warning < error
        'level' => getenv('LOG_LEVEL') ?: 'debug',
        // Rotate when file exceeds this size (in bytes)
        'max_bytes' => (int) (getenv('LOG_MAX_BYTES') ?: (5 * 1024 * 1024)), // 5 MB
        'permissions' => 0644,
    ],
];
