<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientsSeeder extends Seeder
{
    public function run(): void
    {
        Client::factory(3)->actiu()->create();
        Client::factory()->inactiu()->create();
    }
}

