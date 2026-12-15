<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use DateTimeImmutable;
use DateTimeZone;
use PDO;

/**
 * Repositório PDO para categorias de tarefas com isolamento por usuário.
 */
final class PdoCategoryRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * Cria uma categoria para o usuário informado.
     *
     * @return array<string, mixed>
     */
    public function create(int $userId, string $name, string $color = '#6c757d'): array
    {
        $now = gmdate('Y-m-d\TH:i:s\Z');
        $stmt = $this->pdo->prepare(
            'INSERT INTO categories (user_id, name, color, created_at, updated_at)
             VALUES (:user_id, :name, :color, :created_at, :updated_at)
             RETURNING id, user_id, name, color, created_at, updated_at'
        );
        $stmt->execute([
            'user_id' => $userId,
            'name' => trim($name),
            'color' => $color !== '' ? $color : '#6c757d',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        /** @var array<string, mixed> $row */
        $row = $stmt->fetch();
        $row['tasks_count'] = 0;

        return $this->hydrate($row);
    }

    /**
     * Busca uma categoria específica pertencente ao usuário (retorna null se não existir ou for alheia).
     *
     * @return array<string, mixed>|null
     */
    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT c.id, c.name, c.color, c.created_at, c.updated_at, COUNT(t.id) AS tasks_count
             FROM categories c
             LEFT JOIN tasks t ON t.category_id = c.id
             WHERE c.id = :id AND c.user_id = :user_id
             GROUP BY c.id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $row = $stmt->fetch();

        return is_array($row) ? $this->hydrate($row) : null;
    }

    /**
     * Verifica se já existe outra categoria com o mesmo nome (case-insensitive) para o usuário.
     */
    public function existsByNameForUser(int $userId, string $name, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT 1 FROM categories WHERE user_id = :user_id AND LOWER(name) = LOWER(:name)';
        $params = [
            'user_id' => $userId,
            'name' => trim($name),
        ];

        if ($ignoreId !== null) {
            $sql .= ' AND id != :ignore_id';
            $params['ignore_id'] = $ignoreId;
        }

        $sql .= ' LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchColumn() !== false;
    }

    /**
     * Lista categorias do usuário ordenadas por nome com contagem agregada e paginação.
     *
     * @return array{items: list<array<string, mixed>>, meta: array{current_page: int, per_page: int, total: int, last_page: int}}
     */
    public function paginateForUser(int $userId, int $page = 1, int $perPage = 10): array
    {
        $countStmt = $this->pdo->prepare('SELECT COUNT(*) FROM categories WHERE user_id = :user_id');
        $countStmt->execute(['user_id' => $userId]);
        $total = (int) $countStmt->fetchColumn();

        $lastPage = max(1, (int) ceil($total / $perPage));
        $offset = ($page - 1) * $perPage;

        $stmt = $this->pdo->prepare(
            'SELECT c.id, c.name, c.color, c.created_at, c.updated_at, COUNT(t.id) AS tasks_count
             FROM categories c
             LEFT JOIN tasks t ON t.category_id = c.id
             WHERE c.user_id = :user_id
             GROUP BY c.id
             ORDER BY c.name ASC, c.id ASC
             LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $items = array_map(
            fn (array $row): array => $this->hydrate($row),
            $stmt->fetchAll()
        );

        return [
            'items' => $items,
            'meta' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => $lastPage,
            ],
        ];
    }

    /**
     * Atualiza uma categoria pertencente ao usuário.
     *
     * @param array{name?: string, color?: string} $data
     * @return array<string, mixed>|null
     */
    public function updateForUser(int $id, int $userId, array $data): ?array
    {
        $current = $this->findForUser($id, $userId);
        if ($current === null) {
            return null;
        }

        $name = array_key_exists('name', $data) ? trim((string) $data['name']) : (string) $current['name'];
        $color = array_key_exists('color', $data) ? (string) $data['color'] : (string) $current['color'];
        $now = gmdate('Y-m-d\TH:i:s\Z');

        $stmt = $this->pdo->prepare(
            'UPDATE categories
             SET name = :name, color = :color, updated_at = :updated_at
             WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute([
            'name' => $name,
            'color' => $color,
            'updated_at' => $now,
            'id' => $id,
            'user_id' => $userId,
        ]);

        return $this->findForUser($id, $userId);
    }

    /**
     * Exclui uma categoria do usuário (as tarefas associadas recebem `category_id = NULL`).
     */
    public function deleteForUser(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM categories WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Converte tipos e timestamps UTC para o formato canônico do contrato.
     *
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function hydrate(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'name' => (string) $row['name'],
            'color' => (string) $row['color'],
            'tasks_count' => (int) ($row['tasks_count'] ?? 0),
            'created_at' => $this->formatTimestamp((string) $row['created_at']),
            'updated_at' => $this->formatTimestamp((string) $row['updated_at']),
        ];
    }

    private function formatTimestamp(string $value): string
    {
        return (new DateTimeImmutable($value))
            ->setTimezone(new DateTimeZone('UTC'))
            ->format('Y-m-d\TH:i:s\Z');
    }
}
