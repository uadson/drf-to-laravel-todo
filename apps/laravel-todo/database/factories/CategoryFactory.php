<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Fábrica de dados de teste para `Category`.
 *
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define o estado padrão da categoria.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->unique()->words(2, true),
            'color' => '#6c757d',
        ];
    }
}
