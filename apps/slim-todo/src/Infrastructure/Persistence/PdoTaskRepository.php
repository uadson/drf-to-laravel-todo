<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Enums\TaskPriority;
use App\Domain\Enums\TaskStatus;
use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use PDO;

/**
 * Repositório PDO para tarefas TODO com filtros, busca, ordenação e paginação explícitos em SQL.
 */
final class PdoTaskRepository
{
    /** @var list<string> */
    public const ALLOWED_ORDERINGS = [
        'created_at',
        '-created_at',
        'due_date',
        '-due_date',
        'priority',
        '-priority',
        'title',
        '-title',
    ];

    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * Cria uma nova tarefa aplicando defaults e gerenciando `completed_at` (FR-010).
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function create(int $userId, array $data): array
    {
        $now = gmdate('Y-m-d\TH:i:s\Z');
        $status = (string) ($data['status'] ?? TaskStatus::Pending->value);
        $priority = (string) ($data['priority'] ?? TaskPriority::Medium->value);
        $completedAt = $status === TaskStatus::Done->value ? $now : null;

        $stmt = $this->pdo->prepare(
            'INSERT INTO tasks (user_id, category_id, title, description, status, priority, due_date, completed_at, created_at, updated_at)
             VALUES (:user_id, :category_id, :title, :description, :status, :priority, :due_date, :completed_at, :created_at, :updated_at)
             RETURNING id'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $categoryId = $data['category_id'] ?? null;
        $stmt->bindValue(':category_id', $categoryId !== null ? (int) $categoryId : null, $categoryId !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $stmt->bindValue(':title', trim((string) $data['title']));
        $stmt->bindValue(':description', (string) ($data['description'] ?? ''));
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':priority', $priority);
        $dueDate = $data['due_date'] ?? null;
        $stmt->bindValue(':due_date', $dueDate !== null ? (string) $dueDate : null, $dueDate !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':completed_at', $completedAt, $completedAt !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':created_at', $now);
        $stmt->bindValue(':updated_at', $now);
        $stmt->execute();

        $taskId = (int) $stmt->fetchColumn();

        /** @var array<string, mixed> $created */
        $created = $this->findForUser($taskId, $userId);
        return $created;
    }

    /**
     * Busca uma tarefa específica pertencente ao usuário carregando a categoria via LEFT JOIN.
     *
     * @return array<string, mixed>|null
     */
    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT t.id, t.title, t.description, t.status, t.priority, t.due_date, t.completed_at,
                    t.category_id, t.created_at, t.updated_at,
                    c.name AS category_name, c.color AS category_color
             FROM tasks t
             LEFT JOIN categories c ON c.id = t.category_id
             WHERE t.id = :id AND t.user_id = :user_id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);
        $row = $stmt->fetch();

        return is_array($row) ? $this->hydrate($row) : null;
    }

    /**
     * Atualiza uma tarefa do usuário preservando ou limpando `completed_at` conforme `status`.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>|null
     */
    public function updateForUser(int $id, int $userId, array $data): ?array
    {
        $current = $this->findForUser($id, $userId);
        if ($current === null) {
            return null;
        }

        $now = gmdate('Y-m-d\TH:i:s\Z');
        $title = array_key_exists('title', $data) ? trim((string) $data['title']) : (string) $current['title'];
        $description = array_key_exists('description', $data) ? (string) $data['description'] : (string) $current['description'];
        $status = array_key_exists('status', $data) ? (string) $data['status'] : (string) $current['status'];
        $priority = array_key_exists('priority', $data) ? (string) $data['priority'] : (string) $current['priority'];
        $dueDate = array_key_exists('due_date', $data) ? $data['due_date'] : $current['due_date'];
        $categoryId = array_key_exists('category_id', $data) ? $data['category_id'] : $current['category_id'];

        $completedAt = $current['completed_at'];
        if ($status === TaskStatus::Done->value) {
            if ($completedAt === null) {
                $completedAt = $now;
            }
        } else {
            $completedAt = null;
        }

        $stmt = $this->pdo->prepare(
            'UPDATE tasks
             SET category_id = :category_id,
                 title = :title,
                 description = :description,
                 status = :status,
                 priority = :priority,
                 due_date = :due_date,
                 completed_at = :completed_at,
                 updated_at = :updated_at
             WHERE id = :id AND user_id = :user_id'
        );
        $stmt->bindValue(':category_id', $categoryId !== null ? (int) $categoryId : null, $categoryId !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':description', $description);
        $stmt->bindValue(':status', $status);
        $stmt->bindValue(':priority', $priority);
        $stmt->bindValue(':due_date', $dueDate !== null ? (string) $dueDate : null, $dueDate !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':completed_at', $completedAt !== null ? (string) $completedAt : null, $completedAt !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $stmt->bindValue(':updated_at', $now);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();

        return $this->findForUser($id, $userId);
    }

    /**
     * Exclui uma tarefa pertencente ao usuário.
     */
    public function deleteForUser(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM tasks WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $userId]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Lista tarefas do usuário com filtros combinados, busca `ILIKE`, ordenação semântica e paginação.
     *
     * @param array{status?: ?string, priority?: ?string, category?: int|string|null, search?: ?string, ordering?: ?string} $filters
     * @return array{items: list<array<string, mixed>>, meta: array{current_page: int, per_page: int, total: int, last_page: int}}
     */
    public function paginateForUser(int $userId, array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $where = ['t.user_id = :user_id'];
        $params = ['user_id' => $userId];

        if (!empty($filters['status'])) {
            $where[] = 't.status = :status';
            $params['status'] = (string) $filters['status'];
        }

        if (!empty($filters['priority'])) {
            $where[] = 't.priority = :priority';
            $params['priority'] = (string) $filters['priority'];
        }

        if (isset($filters['category']) && $filters['category'] !== '') {
            if ((string) $filters['category'] === 'none') {
                $where[] = 't.category_id IS NULL';
            } else {
                $where[] = 't.category_id = :category_id';
                $params['category_id'] = (int) $filters['category'];
            }
        }

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $where[] = '(t.title ILIKE :search OR t.description ILIKE :search)';
            $params['search'] = "%{$search}%";
        }

        $whereSql = implode(' AND ', $where);
        $orderBySql = $this->resolveOrderBy((string) ($filters['ordering'] ?? '-created_at'));

        $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM tasks t WHERE {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $lastPage = max(1, (int) ceil($total / $perPage));
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT t.id, t.title, t.description, t.status, t.priority, t.due_date, t.completed_at,
                       t.category_id, t.created_at, t.updated_at,
                       c.name AS category_name, c.color AS category_color
                FROM tasks t
                LEFT JOIN categories c ON c.id = t.category_id
                WHERE {$whereSql}
                ORDER BY {$orderBySql}
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $paramType = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue(':' . $key, $value, $paramType);
        }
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
     * Resolve cláusula ORDER BY via whitelist estrita para impedir SQL Injection.
     */
    private function resolveOrderBy(string $ordering): string
    {
        $selected = $ordering !== '' ? $ordering : '-created_at';
        if (!in_array($selected, self::ALLOWED_ORDERINGS, true)) {
            throw new InvalidArgumentException("Ordenação inválida: {$selected}");
        }

        $direction = str_starts_with($selected, '-') ? 'DESC' : 'ASC';
        $field = ltrim($selected, '-');

        if ($field === 'priority') {
            return "CASE t.priority WHEN 'low' THEN 1 WHEN 'medium' THEN 2 WHEN 'high' THEN 3 ELSE 2 END {$direction}, t.id DESC";
        }

        return "t.{$field} {$direction}, t.id DESC";
    }

    /**
     * Converte tipos, categoria aninhada e timestamps UTC para o formato do contrato REST.
     *
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function hydrate(array $row): array
    {
        $categoryId = $row['category_id'] !== null ? (int) $row['category_id'] : null;
        $category = $categoryId !== null ? [
            'id' => $categoryId,
            'name' => (string) $row['category_name'],
            'color' => (string) $row['category_color'],
        ] : null;

        return [
            'id' => (int) $row['id'],
            'title' => (string) $row['title'],
            'description' => (string) $row['description'],
            'status' => (string) $row['status'],
            'priority' => (string) $row['priority'],
            'due_date' => $row['due_date'] !== null ? (string) $row['due_date'] : null,
            'completed_at' => $this->formatNullableTimestamp($row['completed_at'] ?? null),
            'category_id' => $categoryId,
            'category' => $category,
            'created_at' => $this->formatTimestamp((string) $row['created_at']),
            'updated_at' => $this->formatTimestamp((string) $row['updated_at']),
        ];
    }

    private function formatNullableTimestamp(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return $this->formatTimestamp((string) $value);
    }

    private function formatTimestamp(string $value): string
    {
        return (new DateTimeImmutable($value))
            ->setTimezone(new DateTimeZone('UTC'))
            ->format('Y-m-d\TH:i:s\Z');
    }
}
