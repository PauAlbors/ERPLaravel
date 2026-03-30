<?php

namespace Database\Seeders;

use App\Models\Comentari;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class ComentarisSeeder extends Seeder
{
    public function run(): void
    {
        $tickets = Ticket::query()->with('projecte.projecte_user', 'projecte.client', 'creador')->get();

        if ($tickets->isEmpty()) {
            return;
        }

        foreach ($tickets as $ticket) {
            // Recopilar posibles comentaristas: dev del proyecto, gestor, cliente
            $possibleCommenters = collect();

            // Devs del proyecto
            if ($ticket->projecte) {
                $possibleCommenters = $possibleCommenters->merge($ticket->projecte->projecte_user->pluck('id'));
            }

            // Gestor del proyecto
            if ($ticket->projecte && $ticket->projecte->gestor_id) {
                $possibleCommenters->push($ticket->projecte->gestor_id);
            }

            // Cliente del proyecto
            if ($ticket->projecte && $ticket->projecte->client_id) {
                $clientUsers = User::query()
                    ->where('client_id', $ticket->projecte->client_id)
                    ->pluck('id');
                $possibleCommenters = $possibleCommenters->merge($clientUsers);
            }

            $possibleCommenters = $possibleCommenters->unique()->values();

            if ($possibleCommenters->isEmpty()) {
                continue;
            }

            // 3 comentarios por ticket
            for ($i = 0; $i < 3; $i++) {
                Comentari::factory()->create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $possibleCommenters->random(),
                    'data' => fake()->dateTimeBetween($ticket->created_at ?? '-30 days', 'now'),
                ]);
            }
        }
    }
}

