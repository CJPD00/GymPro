<?php

namespace Database\Factories;

use App\Models\Attendance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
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
            'check_in_date' => $this->faker->date(),
            'check_in_time' => $this->faker->time(),
            'notes' => $this->faker->sentence(),
        ];
    }
}
