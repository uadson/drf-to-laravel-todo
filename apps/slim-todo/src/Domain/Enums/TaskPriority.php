<?php

declare(strict_types=1);

namespace App\Domain\Enums;

/**
 * Níveis de prioridade permitidos para uma tarefa.
 */
enum TaskPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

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
