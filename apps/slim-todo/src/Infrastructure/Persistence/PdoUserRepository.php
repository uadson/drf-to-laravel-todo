<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use PDO;

/**
 * Repositório PDO para operações de persistência de usuários.
 *
 * Equivalente pedagógico: `CustomUserManager` (DRF) e `User` Eloquent (Laravel).
 */
final class PdoUserRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * Cria um usuário normalizando o e-mail para minúsculas.
     *
     * @return array{id: int, name: string, email: string, password: string, created_at: string, updated_at: string}
     */
    public function create(string $name, string $email, string $passwordHash): array
    {
        $now = gmdate('Y-m-d\TH:i:s\Z');
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (name, email, password, created_at, updated_at)
             VALUES (:name, :email, :password, :created_at, :updated_at)
             RETURNING id, name, email, password, created_at, updated_at'
        );
        $stmt->execute([
            'name' => trim($name),
            'email' => mb_strtolower(trim($email)),
            'password' => $passwordHash,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        /** @var array{id: int, name: string, email: string, password: string, created_at: string, updated_at: string} $row */
        $row = $stmt->fetch();
        $row['id'] = (int) $row['id'];
        return $row;
    }

    /**
     * Busca um usuário pelo endereço de e-mail normalizado.
     *
     * @return array{id: int, name: string, email: string, password: string, created_at: string, updated_at: string}|null
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, email, password, created_at, updated_at
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => mb_strtolower(trim($email))]);
        $row = $stmt->fetch();

        if (!is_array($row)) {
            return null;
        }

        $row['id'] = (int) $row['id'];
        return $row;
    }

    /**
     * Busca um usuário pelo identificador numérico.
     *
     * @return array{id: int, name: string, email: string, password: string, created_at: string, updated_at: string}|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, email, password, created_at, updated_at
             FROM users
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        if (!is_array($row)) {
            return null;
        }

        $row['id'] = (int) $row['id'];
        return $row;
    }
}
