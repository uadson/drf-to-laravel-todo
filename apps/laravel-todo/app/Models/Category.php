<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Categoria de organização de tarefas pertencente a um usuário.
 *
 * Equivalente pedagógico no DRF: `todos.models.Category`.
 */
#[Fillable(['user_id', 'name', 'color'])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    /**
     * Valores padrão em memória alinhados ao schema do banco.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'color' => '#6c757d',
    ];

    /**
     * Usuário proprietário da categoria.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Tarefas vinculadas a esta categoria.
     *
     * @return HasMany<Task, $this>
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
