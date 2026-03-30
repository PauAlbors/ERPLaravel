<?php

namespace Database\Seeders;

use App\Models\RegistreTemps;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class RegistreTempsSeeder extends Seeder
{
    public function run(): void
    {
        $tickets = Ticket::query()->get();

        if ($tickets->isEmpty()) {
            return;
        }

        foreach ($tickets as $ticket) {
            // No crear registros en tickets cerrados (TANCAT)
            if ($ticket->estat === 'TANCAT') {
                continue;
            }

            // Solo si el ticket tiene un dev asignado
            if (!$ticket->assignat_a) {
                continue;
            }

            // 30% de probabilidad de NO tener registros de tiempo
            if (fake()->boolean(30)) {
                continue;
            }

            // Número aleatorio de registros: 1-8 (variabilidad total)
            $numRegistros = fake()->numberBetween(1, 8);
            $dailyHours = [];
            $totalHoursForProject = 0;

            for ($i = 0; $i < $numRegistros; $i++) {
                $hores = fake()->randomFloat(2, 0.5, 8);

                // Garantizar no superar 12h diarias
                $data = fake()->dateTimeBetween($ticket->created_at ?? '-30 days', 'now')->format('Y-m-d');

                if (!isset($dailyHours[$data])) {
                    $dailyHours[$data] = 0;
                }

                // Si sumaría más de 12h, reducir las horas
                if ($dailyHours[$data] + $hores > 12) {
                    $hores = 12 - $dailyHours[$data];
                }

                if ($hores > 0) {
                    $dailyHours[$data] += $hores;
                    $totalHoursForProject += $hores;

                    RegistreTemps::create([
                        'ticket_id' => $ticket->id,
                        'user_id' => $ticket->assignat_a,
                        'data' => $data,
                        'hores_treballades' => $hores,
                        'descripcio_treball' => fake()->paragraph(),
                    ]);
                }
            }

            // Sumar las horas al proyecto
            if ($totalHoursForProject > 0 && $ticket->projecte) {
                $ticket->projecte->increment('pressupost_hores_reals', $totalHoursForProject);
            }
        }
    }
}


