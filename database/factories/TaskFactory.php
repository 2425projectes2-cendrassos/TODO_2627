<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'task' => fake()->sentence(4),
            'done' => fake()->boolean(30), // 30% de probabilitat que la tasca estigui feta.
            'user_id' => User::factory(),
            //
        ];
    }
}
