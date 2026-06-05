<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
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
            'birth_date' => $this->faker->date(),
            'photo_url' => $this->faker->imageUrl(),
            'trainer_id' => \App\Models\Trainer::factory(),
            'routine_id' => \App\Models\ExerciseRoutine::factory(),
            'driver_id' => \App\Models\Driver::factory(),
            'membership_type' => $this->faker->randomElement(['Mensual', 'Trimestral', 'Semestral', 'Anual']),
            'membership_status' => $this->faker->randomElement(['Activa', 'Vencida', 'Suspendida']),
            'membership_expiry_date' => $this->faker->date(),
            'join_date' => $this->faker->date(),
            'status' => $this->faker->randomElement(['Activo', 'Inactivo']),
            'emergency_contact' => $this->faker->phoneNumber(),
            'notes' => $this->faker->sentence(),
        ];
    }
}
