<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comentari>
 */
class ComentariFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ticket_id' => Ticket::query()->inRandomOrder()->value('id') ?? Ticket::factory(),
            'user_id' => User::query()->inRandomOrder()->value('id') ?? User::factory(),
            'contingut' => $this->faker->paragraph(),
            'data' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }
}

