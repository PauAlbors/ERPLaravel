<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Projecte;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectesSeeder extends Seeder
{
    public function run(): void
    {
        $clients = Client::query()->pluck('id');
        $gestors = User::query()->where('rol', 'GESTOR')->pluck('id');

        if ($clients->isEmpty() || $gestors->isEmpty()) {
            return;
        }

        // 5 proyectos por gestor
        foreach ($gestors as $gestorId) {
            for ($i = 0; $i < 5; $i++) {
                Projecte::factory()->create([
                    'client_id' => $clients->random(),
                    'gestor_id' => $gestorId,
                ]);
            }
        }
    }
}
