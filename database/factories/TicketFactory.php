<?php

namespace Database\Factories;

use App\Models\Projecte;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $projecteId = Projecte::query()->inRandomOrder()->value('id')
            ?? Projecte::factory()->create()->id;

        $creadorId = User::query()->inRandomOrder()->value('id')
            ?? User::factory()->create()->id;
        $estat = $this->faker->randomElement(['NOU', 'ASSIGNAT', 'EN_PROGRES', 'EN_REVISIO', 'TANCAT']);

        return [
            'projecte_id' => $projecteId,
            'creador_id' => $creadorId,
            'titol' => $this->faker->sentence(6),
            'descripcio' => $this->faker->optional(0.8)->paragraph(),
            'codi_ticket' => Ticket::generarCodi($projecteId),
            'estat' => $estat,
        ];
    }
}
