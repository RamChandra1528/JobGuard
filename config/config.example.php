<?php

declare(strict_types=1);

/**
 * Application + database configuration.
 * Copy this file to config.php and update values per environment.
 */
return [
    'app' => [
        'name' => 'Smart Job Scam Detection System',
        'env' => 'local',
        'base_url' => 'http://localhost/JobGuard/public',
        'session_name' => 'jobguard_session',
        'csrf_token_key' => '_csrf',
        'timezone' => 'UTC',
    ],
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'database' => 'jobguard',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'security' => [
        'max_upload_mb' => 5,
        'allowed_upload_extensions' => ['txt', 'pdf'],
        'password_algo' => PASSWORD_BCRYPT,
    ],
];
