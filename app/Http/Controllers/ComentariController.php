<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComentariRequest;
use App\Models\Comentari;
use App\Models\Projecte;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class ComentariController extends Controller
{
    public function create(Projecte $projecte, Ticket $ticket)
    {
        return redirect()->route('projectes.tickets.show', compact('projecte', 'ticket'));
    }

    public function store(StoreComentariRequest $request, Projecte $projecte, Ticket $ticket)
    {
        $this->authorize('create', [Comentari::class, $ticket]);

        if ($request->validated()) {
            Comentari::create([
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'contingut' => $request->input('contingut'),
                'data' => now(),
            ]);
        } else
            return redirect()
                ->route('projectes.tickets.show', compact('projecte', 'ticket'))
                ->with('error', 'Error al afegir el comentari!');


        return redirect()
            ->route('projectes.tickets.show', compact('projecte', 'ticket'))
            ->with('success', 'Comentari afegit correctament!');
    }

    public function destroy(Projecte $projecte, Ticket $ticket, Comentari $comentari)
    {
        $this->authorize('delete', $comentari);

        $comentari->delete();

        return redirect()
            ->route('projectes.tickets.show', compact('projecte', 'ticket'))
            ->with('success', 'Comentari eliminat correctament!');
    }
}

