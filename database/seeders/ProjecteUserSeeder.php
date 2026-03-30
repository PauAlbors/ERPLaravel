<?php

namespace Database\Seeders;

use App\Models\Projecte;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjecteUserSeeder extends Seeder
{
    public function run(): void
    {
        $developerIds = User::query()
            ->where('rol', 'DESENVOLUPADOR')
            ->pluck('id')
            ->values();

        $gestors = User::query()
            ->where('rol', 'GESTOR')
            ->pluck('id')
            ->values();

        if ($developerIds->isEmpty() || $gestors->isEmpty()) {
            return;
        }

        // Por cada gestor
        foreach ($gestors as $gestorId) {
            // Seleccionar 2-4 devs para este gestor
            $maxDevsPerGestor = min(4, $developerIds->count());
            $minDevsPerGestor = min(2, $maxDevsPerGestor);
            $selectedDevsCount = fake()->numberBetween($minDevsPerGestor, $maxDevsPerGestor);
            $selectedDevs = $developerIds->shuffle()->take($selectedDevsCount);

            // Obtener proyectos de este gestor
            $projectsOfGestor = Projecte::query()
                ->where('gestor_id', $gestorId)
                ->pluck('id');

            // Para cada proyecto del gestor, asignar 1-3 devs de los seleccionados
            foreach ($projectsOfGestor as $projectId) {
                $maxDevsPerProject = min(3, $selectedDevs->count());
                $minDevsPerProject = min(1, $maxDevsPerProject);
                $devsForProject = $selectedDevs->shuffle()->take(
                    fake()->numberBetween($minDevsPerProject, $maxDevsPerProject)
                )->all();

                Projecte::find($projectId)->projecte_user()->sync($devsForProject);
            }
        }
    }
}
