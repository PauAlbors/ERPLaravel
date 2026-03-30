<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create();
        User::factory()->gestor()->create();
        User::factory()->desenvolupador()->create();

        $clients = Client::all();
        foreach ($clients as $client) {
            User::factory()->client($client->id)->create();
        }

        User::factory(fake()->numberBetween(1, 2))->gestor()->create();
        User::factory(fake()->numberBetween(4, 6))->desenvolupador()->create();
    }
}

