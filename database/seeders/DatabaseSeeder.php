<?php

namespace Database\Seeders;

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
        $this->call([
            ClientsSeeder::class,
            UsersSeeder::class,
            ProjectesSeeder::class,
            ConfiguracioProjectesSeeder::class,
            ProjecteUserSeeder::class,
            TicketsSeeder::class,
            ComentarisSeeder::class,
            RegistreTempsSeeder::class,
        ]);
    }
}
