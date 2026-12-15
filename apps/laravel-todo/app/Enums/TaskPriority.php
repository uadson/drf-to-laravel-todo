<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Níveis de prioridade permitidos para uma tarefa.
 *
 * Equivalente pedagógico no DRF: `todos.models.TaskPriority`.
 */
enum TaskPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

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
