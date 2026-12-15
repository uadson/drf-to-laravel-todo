<?php

declare(strict_types=1);

namespace Tests;

use PDO;

/**
 * Classe base para testes do Slim 4 que utilizam PostgreSQL real (`slim_todo_test`).
 */
abstract class DatabaseTestCase extends TestCase
{
    private static bool $migrated = false;

    protected PDO $pdo;

    protected function setUp(): void
    {
        parent::setUp();

        /** @var PDO $pdo */
        $pdo = $this->app->getContainer()?->get(PDO::class);
        $this->pdo = $pdo;

        if (!self::$migrated) {
            $migrations = glob(dirname(__DIR__) . '/database/migrations/*.php');
            if (is_array($migrations) && $migrations !== []) {
                $cmd = 'php ' . escapeshellarg(dirname(__DIR__) . '/vendor/bin/phinx') . ' migrate -e testing';
                exec($cmd, $output, $exitCode);
                if ($exitCode !== 0) {
                    $this->fail('Falha ao aplicar migrations Phinx em testing: ' . implode("\n", $output));
                }
            }
            self::$migrated = true;
        }

        $this->truncateExistingTables();
    }

    /**
     * Limpa todas as tabelas de domínio existentes para manter testes independentes.
     */
    private function truncateExistingTables(): void
    {
        $tables = ['tasks', 'categories', 'api_tokens', 'users'];
        $existing = [];

        $stmt = $this->pdo->query(
            "SELECT tablename FROM pg_tables WHERE schemaname = 'public'"
        );
        $available = $stmt !== false ? $stmt->fetchAll(PDO::FETCH_COLUMN) : [];

        foreach ($tables as $table) {
            if (in_array($table, $available, true)) {
                $existing[] = $table;
            }
        }

        if ($existing !== []) {
            $this->pdo->exec('TRUNCATE TABLE ' . implode(', ', $existing) . ' RESTART IDENTITY CASCADE');
        }
    }
}
