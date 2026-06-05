<?php

namespace Database\Factories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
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
            'amount' => $this->faker->randomFloat(2, 50, 500),
            'payment_date' => $this->faker->date(),
            'payment_method' => $this->faker->randomElement(['Efectivo', 'Transferencia', 'Tarjeta Débito', 'Tarjeta Crédito', 'Otro']),
            'concept' => $this->faker->randomElement(['Membresía Mensual', 'Trimestral', 'Semestral', 'Anual', 'Clase Personal', 'Producto', 'Otro']),
            'status' => $this->faker->randomElement(['Pagado', 'Pendiente', 'Cancelado']),
            'notes' => $this->faker->sentence(),
        ];
    }
}
