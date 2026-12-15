<?php

declare(strict_types=1);

use Dotenv\Dotenv;

require_once __DIR__ . '/vendor/autoload.php';

if (is_file(__DIR__ . '/.env')) {
    Dotenv::createImmutable(__DIR__)->safeLoad();
}

$dbHost = $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: 'postgres';
$dbPort = (int) ($_ENV['DB_PORT'] ?? getenv('DB_PORT') ?: 5432);
$dbUser = $_ENV['DB_USERNAME'] ?? getenv('DB_USERNAME') ?: 'todo_user';
$dbPass = $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?: 'todo_dev_password';
$dbDev = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: 'slim_todo';
$dbTest = $_ENV['DB_TEST_DATABASE'] ?? getenv('DB_TEST_DATABASE') ?: 'slim_todo_test';

return [
    'paths' => [
        'migrations' => '%%PHINX_CONFIG_DIR%%/database/migrations',
        'seeds' => '%%PHINX_CONFIG_DIR%%/database/seeds',
    ],
    'environments' => [
        'default_migration_table' => 'phinxlog',
        'default_environment' => 'development',
        'development' => [
            'adapter' => 'pgsql',
            'host' => $dbHost,
            'name' => $dbDev,
            'user' => $dbUser,
            'pass' => $dbPass,
            'port' => $dbPort,
            'charset' => 'utf8',
        ],
        'testing' => [
            'adapter' => 'pgsql',
            'host' => $dbHost,
            'name' => $dbTest,
            'user' => $dbUser,
            'pass' => $dbPass,
            'port' => $dbPort,
            'charset' => 'utf8',
        ],
    ],
    'version_order' => 'creation',
];
