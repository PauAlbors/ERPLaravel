<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->company(),
            'cif' => strtoupper(fake()->bothify('??########')),
            'email_contacte' => fake()->unique()->safeEmail(),
            'telefon' => fake()->phoneNumber(),
            'direccio' => fake()->address(),
            'actiu' => true,
        ];
    }

    public function actiu(): static
    {
        return $this->state(fn () => ['actiu' => true]);
    }

    public function inactiu(): static
    {
        return $this->state(fn () => ['actiu' => false]);
    }
}

