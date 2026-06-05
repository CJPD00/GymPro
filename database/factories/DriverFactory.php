<?php

namespace Database\Factories;

use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Driver>
 */
class DriverFactory extends Factory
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
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'vehicle' => $this->faker->word(),
            'schedule' => $this->faker->word(),
            'salary' => $this->faker->randomFloat(2, 800, 3000),
            'status' => $this->faker->randomElement(['Activo', 'Inactivo']),
            'notes' => $this->faker->sentence(),
        ];
    }
}
