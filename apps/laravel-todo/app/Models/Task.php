<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use InvalidArgumentException;

/**
 * Tarefa TODO pertencente a um usuário e opcionalmente associada a uma categoria.
 *
 * Equivalente pedagógico no DRF: `todos.models.Task` e `TaskQuerySet`.
 */
#[Fillable(['user_id', 'category_id', 'title', 'description', 'status', 'priority', 'due_date'])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    /**
     * Campos permitidos para ordenação via API REST.
     *
     * @var list<string>
     */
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

    /**
     * Valores padrão em memória alinhados ao contrato REST.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'description' => '',
        'status' => 'pending',
        'priority' => 'medium',
    ];

    /**
     * Registra regras automáticas de ciclo de vida do modelo.
     */
    protected static function booted(): void
    {
        static::saving(function (Task $task): void {
            if ($task->status === TaskStatus::Done) {
                if ($task->completed_at === null) {
                    $task->completed_at = now()->utc();
                }
            } else {
                $task->completed_at = null;
            }
        });
    }

    /**
     * Define conversões de tipos dos atributos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => TaskStatus::class,
            'priority' => TaskPriority::class,
            'due_date' => 'date:Y-m-d',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Usuário proprietário da tarefa.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Categoria opcional associada à tarefa.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Escopo para restringir tarefas ao usuário proprietário carregando a categoria.
     *
     * @param Builder<Task> $query
     * @return Builder<Task>
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId)->with('category');
    }

    /**
     * Filtra tarefas por status quando informado.
     *
     * @param Builder<Task> $query
     * @return Builder<Task>
     */
    public function scopeWithStatus(Builder $query, ?string $status): Builder
    {
        if ($status === null || $status === '') {
            return $query;
        }

        return $query->where('status', $status);
    }

    /**
     * Filtra tarefas por prioridade quando informada.
     *
     * @param Builder<Task> $query
     * @return Builder<Task>
     */
    public function scopeWithPriority(Builder $query, ?string $priority): Builder
    {
        if ($priority === null || $priority === '') {
            return $query;
        }

        return $query->where('priority', $priority);
    }

    /**
     * Filtra tarefas por categoria numérica ou pelo marcador `'none'`.
     *
     * @param Builder<Task> $query
     * @return Builder<Task>
     */
    public function scopeWithCategory(Builder $query, int|string|null $category): Builder
    {
        if ($category === null || $category === '') {
            return $query;
        }

        if ((string) $category === 'none') {
            return $query->whereNull('category_id');
        }

        return $query->where('category_id', (int) $category);
    }

    /**
     * Busca case-insensitive em `title` e `description`.
     *
     * @param Builder<Task> $query
     * @return Builder<Task>
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $clean = trim((string) $term);
        if ($clean === '') {
            return $query;
        }

        $like = "%{$clean}%";

        return $query->where(function (Builder $sub) use ($like): void {
            $sub->where('title', 'ilike', $like)
                ->orWhere('description', 'ilike', $like);
        });
    }

    /**
     * Aplica ordenação conforme whitelist do contrato, tratando prioridade semanticamente.
     *
     * @param Builder<Task> $query
     * @return Builder<Task>
     */
    public function scopeOrderByContract(Builder $query, ?string $ordering = null): Builder
    {
        $selected = $ordering !== null && $ordering !== '' ? $ordering : '-created_at';
        if (!in_array($selected, self::ALLOWED_ORDERINGS, true)) {
            throw new InvalidArgumentException("Ordenação inválida: {$selected}");
        }

        $isDesc = str_starts_with($selected, '-');
        $field = ltrim($selected, '-');
        $direction = $isDesc ? 'DESC' : 'ASC';

        if ($field === 'priority') {
            return $query
                ->orderByRaw("CASE priority WHEN 'low' THEN 1 WHEN 'medium' THEN 2 WHEN 'high' THEN 3 ELSE 2 END {$direction}")
                ->orderByDesc('id');
        }

        return $query->orderBy($field, $isDesc ? 'desc' : 'asc')->orderByDesc('id');
    }
}
