<?php

namespace Database\Seeders;

use App\Models\Projecte;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class TicketsSeeder extends Seeder
{
    public function run(): void
    {
        $projectes = Projecte::query()->with('projecte_user', 'client')->get();

        if ($projectes->isEmpty()) {
            return;
        }

        foreach ($projectes as $projecte) {
            $devsInProject = $projecte->projecte_user->pluck('id')->all();

            if (empty($devsInProject)) {
                continue;
            }

            $createdTickets = [];

            // 1 ticket del cliente
            $clientUser = $projecte->client?->users()->first();
            $clientTicket = null;

            if ($clientUser) {
                $assignedDev = collect($devsInProject)->random();
                $clientTicket = Ticket::factory()->make([
                    'projecte_id' => $projecte->id,
                    'creador_id' => $clientUser->id,
                    'assignat_a' => $assignedDev,
                ]);
                $clientTicket->codi_ticket = Ticket::generarCodi($projecte->id);
                $clientTicket->save();
                $createdTickets[] = $clientTicket->id;
            }

            // 1 ticket por cada dev
            foreach ($devsInProject as $devId) {
                $devTicket = Ticket::factory()->make([
                    'projecte_id' => $projecte->id,
                    'creador_id' => $devId,
                    'assignat_a' => $devId,
                ]);
                $devTicket->codi_ticket = Ticket::generarCodi($projecte->id);
                $devTicket->save();
                $createdTickets[] = $devTicket->id;
            }

            // Crear 1-2 tickets hijos (al azar) en 1-2 tickets (al azar)
            // IMPORTANTE: Solo crear tickets hijos en tickets que NO estén TANCAT
            if (count($createdTickets) >= 2) {
                // Filtrar solo los tickets que NO estén tancats
                $activeTickets = collect($createdTickets)->filter(function ($ticketId) {
                    $ticket = Ticket::find($ticketId);
                    return $ticket && $ticket->estat !== 'TANCAT';
                })->values();

                if ($activeTickets->count() >= 1) {
                    $ticketsParentCandidates = $activeTickets->shuffle();
                    $numParentTickets = fake()->numberBetween(1, min(2, $ticketsParentCandidates->count()));

                    for ($i = 0; $i < $numParentTickets; $i++) {
                        $parentTicketId = $ticketsParentCandidates->get($i);
                        $parentTicket = Ticket::find($parentTicketId);

                        if (!$parentTicket || $parentTicket->estat === 'TANCAT') {
                            continue;
                        }

                        $numChildTickets = fake()->numberBetween(1, 2);

                        for ($j = 0; $j < $numChildTickets; $j++) {
                            $childTicket = Ticket::factory()->make([
                                'projecte_id' => $projecte->id,
                                'ticket_pare_id' => $parentTicketId,
                                'creador_id' => $parentTicket->creador_id,
                                'assignat_a' => $parentTicket->assignat_a,
                            ]);
                            $childTicket->codi_ticket = Ticket::generarCodi($projecte->id);
                            $childTicket->save();
                        }
                    }
                }
            }
        }
    }
}

