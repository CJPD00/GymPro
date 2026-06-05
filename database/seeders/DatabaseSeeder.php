<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'admin',
        ]);

        // Crear Drivers (sin usuario, ya que no se van a loguear)
        \App\Models\Driver::factory(3)->create();

        // Crear Rutinas
        \App\Models\ExerciseRoutine::factory(10)->create();

        // Crear Entrenadores con Usuario asociado
        for ($i = 0; $i < 5; $i++) {
            $user = User::factory()->create([
                'role' => 'trainer',
                'password' => \Illuminate\Support\Facades\Hash::make('123445678')
            ]);
            \App\Models\Trainer::factory()->create([
                'user_id' => $user->id,
                'full_name' => $user->name,
                'email' => $user->email,
            ]);
        }
        
        $trainers = \App\Models\Trainer::all();
        $drivers = \App\Models\Driver::all();
        $routines = \App\Models\ExerciseRoutine::all();

        // Crear Clientes con Usuario asociado
        for ($i = 0; $i < 20; $i++) {
            $user = User::factory()->create([
                'role' => 'client',
                'password' => \Illuminate\Support\Facades\Hash::make('123445678')
            ]);
            $client = \App\Models\Client::factory()->create([
                'user_id' => $user->id,
                'full_name' => $user->name,
                'email' => $user->email,
                'trainer_id' => $trainers->random()->id,
                'driver_id' => $drivers->random()->id,
                'routine_id' => $routines->random()->id,
            ]);

            \App\Models\Payment::factory(2)->create(['client_id' => $client->id]);
            \App\Models\BodyMeasurement::factory(3)->create([
                'client_id' => $client->id,
                'client_name' => $client->full_name
            ]);
            \App\Models\Attendance::factory(5)->create([
                'client_id' => $client->id,
                'client_name' => $client->full_name
            ]);
        }
    }
}
