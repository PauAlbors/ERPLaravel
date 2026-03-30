<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('super3'),
            'remember_token' => Str::random(10),
            'rol' => 'DESENVOLUPADOR',
            'tarifa_hora' => fake()->randomFloat(2, 20, 80),
            'client_id' => null,
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'rol' => 'ADMIN',
            'tarifa_hora' => null,
            'client_id' => null,
        ]);
    }

    public function gestor(): static
    {
        return $this->state(fn () => [
            'rol' => 'GESTOR',
            'tarifa_hora' => fake()->randomFloat(2, 35, 70),
            'client_id' => null,
        ]);
    }

    public function desenvolupador(): static
    {
        return $this->state(fn () => [
            'rol' => 'DESENVOLUPADOR',
            'tarifa_hora' => fake()->randomFloat(2, 25, 60),
            'client_id' => null,
        ]);
    }

    public function client(?int $clientId = null): static
    {
        return $this->state(fn () => [
            'rol' => 'CLIENT',
            'tarifa_hora' => null,
            'client_id' => $clientId
                ?? Client::query()->inRandomOrder()->value('id')
                ?? Client::factory()->create()->id,
        ]);
    }
}

