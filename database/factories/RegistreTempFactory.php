<?php

namespace Database\Factories;

use App\Models\RegistreTemps;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RegistreTemps>
 */
class RegistreTempFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\RegistreTemps>
     */
    protected $model = RegistreTemps::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ticket_id' => Ticket::factory(),
            'user_id' => User::factory(),
            'data' => $this->faker->dateTime('-30 days'),
            'hores_treballades' => $this->faker->randomFloat(2, 0.5, 12),
            'descripcio_treball' => $this->faker->paragraph(),
        ];
    }
}

