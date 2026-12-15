<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Estados permitidos para uma tarefa.
 *
 * Equivalente pedagógico no DRF: `todos.models.TaskStatus`.
 */
enum TaskStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Done = 'done';

    /**
     * Retorna todos os valores escalares permitidos.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
