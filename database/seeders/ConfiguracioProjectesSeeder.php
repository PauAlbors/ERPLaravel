<?php

namespace Database\Seeders;

use App\Models\ConfiguracioProjecte;
use App\Models\Projecte;
use Illuminate\Database\Seeder;

class ConfiguracioProjectesSeeder extends Seeder
{
    public function run(): void
    {
        Projecte::query()->pluck('id')->each(function (int $projecteId) {
            ConfiguracioProjecte::query()->firstOrCreate([
                'projecte_id' => $projecteId,
            ]);
        });
    }
}

