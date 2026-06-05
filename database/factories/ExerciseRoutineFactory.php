<?php

namespace Database\Factories;

use App\Models\ExerciseRoutine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExerciseRoutine>
 */
class ExerciseRoutineFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(),
            'difficulty' => $this->faker->randomElement(['Principiante', 'Intermedio', 'Avanzado']),
            'duration_minutes' => $this->faker->numberBetween(30, 120),
            'category' => $this->faker->randomElement(['Fuerza', 'Cardio', 'Flexibilidad', 'HIIT', 'Funcional', 'Mixto']),
            'exercises' => $this->faker->text(),
        ];
    }
}
