<?php

require_once __DIR__ . '/application/config/env_loader.php';

$host = getenv('DB_HOST') ?: (getenv('DB_HOSTNAME') ?: 'localhost');
$name = getenv('DB_NAME') ?: (getenv('DB_DATABASE') ?: 'agwb');
$user = getenv('DB_USER') ?: (getenv('DB_USERNAME') ?: 'root');
$pass = getenv('DB_PASS');
if ($pass === false) {
    $pass = getenv('DB_PASSWORD') ?: '';
}
$port = getenv('DB_PORT') ?: 3306;

return [
    'paths' => [
        'migrations' => '%%PHINX_CONFIG_DIR%%/db/migrations',
        'seeds'      => '%%PHINX_CONFIG_DIR%%/db/seeds',
    ],
    'environments' => [
        'default_migration_table' => 'agb_phinxlog',
        'default_environment'     => defined('ENVIRONMENT') ? ENVIRONMENT : 'development',
        'development' => [
            'adapter' => 'mysql',
            'host'    => $host,
            'name'    => $name,
            'user'    => $user,
            'pass'    => $pass,
            'port'    => $port,
            'charset' => 'utf8mb4',
        ],
        'production' => [
            'adapter' => 'mysql',
            'host'    => $host,
            'name'    => $name,
            'user'    => $user,
            'pass'    => $pass,
            'port'    => $port,
            'charset' => 'utf8mb4',
        ],
    ],
    'version_order' => 'creation',
];
