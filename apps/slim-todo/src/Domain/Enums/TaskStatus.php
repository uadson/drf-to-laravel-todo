<?php

declare(strict_types=1);

namespace App\Domain\Enums;

/**
 * Estados permitidos para uma tarefa.
 */
enum TaskStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Done = 'done';

    /**
     * Retorna os valores escalares permitidos.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
