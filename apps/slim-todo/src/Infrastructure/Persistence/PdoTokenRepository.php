<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use PDO;

/**
 * Repositório PDO para emissão, validação e revogação de tokens opacos Bearer.
 *
 * Equivalente pedagógico: `authtoken_token` (DRF) e `personal_access_tokens` (Sanctum).
 */
final class PdoTokenRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * Gera um token aleatório seguro, armazena apenas seu hash SHA-256 e retorna o valor plano.
     */
    public function createForUser(int $userId): string
    {
        $plainToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $plainToken);

        $stmt = $this->pdo->prepare(
            'INSERT INTO api_tokens (user_id, token_hash, created_at)
             VALUES (:user_id, :token_hash, :created_at)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'token_hash' => $tokenHash,
            'created_at' => gmdate('Y-m-d\TH:i:s\Z'),
        ]);

        return $plainToken;
    }

    /**
     * Localiza o usuário dono do token plano informado e atualiza `last_used_at`.
     *
     * @return array{id: int, name: string, email: string}|null
     */
    public function findUserByPlainToken(string $plainToken): ?array
    {
        if ($plainToken === '') {
            return null;
        }

        $tokenHash = hash('sha256', $plainToken);
        $stmt = $this->pdo->prepare(
            'SELECT u.id, u.name, u.email
             FROM api_tokens t
             INNER JOIN users u ON u.id = t.user_id
             WHERE t.token_hash = :token_hash
             LIMIT 1'
        );
        $stmt->execute(['token_hash' => $tokenHash]);
        $row = $stmt->fetch();

        if (!is_array($row)) {
            return null;
        }

        $updateStmt = $this->pdo->prepare(
            'UPDATE api_tokens SET last_used_at = :now WHERE token_hash = :token_hash'
        );
        $updateStmt->execute([
            'now' => gmdate('Y-m-d\TH:i:s\Z'),
            'token_hash' => $tokenHash,
        ]);

        return [
            'id' => (int) $row['id'],
            'name' => (string) $row['name'],
            'email' => (string) $row['email'],
        ];
    }

    /**
     * Revoga o token plano especificado.
     */
    public function revokePlainToken(string $plainToken): void
    {
        if ($plainToken === '') {
            return;
        }

        $stmt = $this->pdo->prepare('DELETE FROM api_tokens WHERE token_hash = :token_hash');
        $stmt->execute(['token_hash' => hash('sha256', $plainToken)]);
    }
}
