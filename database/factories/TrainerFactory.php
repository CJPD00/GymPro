<?php

namespace Database\Factories;

use App\Models\Trainer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trainer>
 */
class TrainerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'specialty' => $this->faker->randomElement(['Musculación', 'Cardio', 'CrossFit', 'Yoga', 'Pilates', 'Funcional', 'Artes Marciales', 'Otro']),
            'photo_url' => $this->faker->imageUrl(),
            'status' => $this->faker->randomElement(['Activo', 'Inactivo']),
            'salary' => $this->faker->randomFloat(2, 1000, 5000),
        ];
    }
}
