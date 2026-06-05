<?php

namespace Database\Factories;

use App\Models\BodyMeasurement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BodyMeasurement>
 */
class BodyMeasurementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => \App\Models\Client::factory(),
            'client_name' => $this->faker->name(),
            'measurement_date' => $this->faker->date(),
            'weight' => $this->faker->randomFloat(2, 50, 150),
            'body_fat' => $this->faker->randomFloat(2, 5, 40),
            'chest' => $this->faker->randomFloat(2, 80, 120),
            'waist' => $this->faker->randomFloat(2, 60, 110),
            'hips' => $this->faker->randomFloat(2, 80, 130),
            'arms' => $this->faker->randomFloat(2, 20, 50),
            'legs' => $this->faker->randomFloat(2, 40, 80),
            'notes' => $this->faker->sentence(),
        ];
    }
}
