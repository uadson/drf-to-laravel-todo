<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

use PDO;

/**
 * Fábrica responsável por instanciar conexões PDO com PostgreSQL.
 */
final class ConnectionFactory
{
    /**
     * Cria uma instância configurada de PDO para PostgreSQL.
     *
     * @param array{host: string, port: int, database: string, username: string, password: string} $config
     */
    public static function create(array $config): PDO
    {
        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s',
            $config['host'],
            $config['port'],
            $config['database']
        );

        return new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
