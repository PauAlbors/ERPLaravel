<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Projecte;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Projecte>
 */
class ProjecteFactory extends Factory
{
    public function definition(): array
    {
        $dataInici = fake()->dateTimeBetween('-6 months', '+1 month');

        return [
            'client_id' => Client::query()->inRandomOrder()->value('id') ?? Client::factory(),
            'gestor_id' => User::query()->where('rol', 'GESTOR')->inRandomOrder()->value('id') ?? User::factory()->gestor(),
            'nom' => fake()->sentence(3),
            'descripcio' => fake()->optional()->paragraph(),
            'codi_projecte' => Projecte::generarCodi(),
            'estat' => fake()->randomElement(['PLANIFICACIO', 'EN_CURS', 'PAUSAT', 'FINALIZAT', 'CANCELAT']),
            'data_inici' => $dataInici,
            'data_fi_prevista' => fake()->optional(0.8)->dateTimeBetween($dataInici, '+6 months'),
            'data_fi_real' => null,
            'pressupost_hores_estimades' => fake()->numberBetween(20, 240),
            'pressupost_hores_reals' => 0,
        ];
    }
}


