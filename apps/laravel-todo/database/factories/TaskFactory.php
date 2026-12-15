<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Fábrica de dados de teste para `Task`.
 *
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define o estado padrão da tarefa.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => null,
            'title' => fake()->sentence(3),
            'description' => '',
            'status' => TaskStatus::Pending,
            'priority' => TaskPriority::Medium,
            'due_date' => null,
        ];
    }
}
