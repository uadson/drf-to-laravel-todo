<?php

declare(strict_types=1);

/**
 * Configurações centrais da aplicação Slim 4.
 *
 * Equivalente pedagógico: `config/settings.py` (Django) e `config/*.php` (Laravel).
 */
return static function (): array {
    $env = static function (string $key, string $default = ''): string {
        $value = $_ENV[$key] ?? getenv($key);
        return ($value !== false && $value !== null && $value !== '') ? (string) $value : $default;
    };

    $appEnv = $env('APP_ENV', 'local');
    $dbName = $appEnv === 'testing'
        ? $env('DB_TEST_DATABASE', $env('DB_DATABASE', 'slim_todo_test'))
        : $env('DB_DATABASE', 'slim_todo');

    return [
        'app' => [
            'name' => $env('APP_NAME', 'Slim Todo'),
            'env' => $appEnv,
            'debug' => filter_var($env('APP_DEBUG', 'true'), FILTER_VALIDATE_BOOLEAN),
            'timezone' => $env('APP_TIMEZONE', 'UTC'),
        ],
        'db' => [
            'host' => $env('DB_HOST', 'postgres'),
            'port' => (int) $env('DB_PORT', '5432'),
            'database' => $dbName,
            'username' => $env('DB_USERNAME', 'todo_user'),
            'password' => $env('DB_PASSWORD', 'todo_dev_password'),
        ],
    ];
};
