<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\Projecte;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
	public function index(Projecte $projecte)
	{
		$this->authorize('view', $projecte);
        $user = Auth::user();

        $ticketsQuery = Ticket::query()
                ->where('projecte_id', $projecte->id)
                ->with('creador')
                ->withSum('registresTemps as hores', 'hores_treballades');

        switch ($user->rol) {
          case 'ADMIN':
            break;
          case 'GESTOR':
            $ticketsQuery->whereHas('projecte', fn($projecteQuery) => $projecteQuery->where('gestor_id', $user->id));
            break;
          case 'DESENVOLUPADOR':
            $ticketsQuery->whereHas('projecte', fn($projecteQuery) => $projecteQuery
              ->whereHas('projecte_user', fn($teamQuery) => $teamQuery->where('users.id', $user->id)));
            break;
          case 'CLIENT':
            $ticketsQuery->whereHas('projecte', fn($projecteQuery) => $projecteQuery->where('client_id', $user->client_id));
            break;
          default:
            $ticketsQuery->whereRaw('0 = 1');
            break;
        }

//        if (Schema::hasColumn('tickets', 'prioritat') && Schema::hasColumn('tickets', 'data_deadline')) {
//          $ticketsQuery
//              ->orderByDesc('prioritat')
//              ->orderBy('data_deadline');
//        } else {
//          $ticketsQuery->orderByDesc('created_at');
//        }

        $ticketsQuery->orderByDesc('created_at');

        $tickets = $ticketsQuery
          ->paginate(10)
          ->withQueryString();

		return view('tickets.index', compact('projecte', 'tickets'));
	}

	public function create(Projecte $projecte)
	{
		$this->authorize('create', [Ticket::class, $projecte]);
        $user = Auth::user();
        $ticketPare = null;

		return view('tickets.form', compact('projecte', 'user', 'ticketPare'));
	}

    public function createFill(Projecte $projecte, Ticket $ticket)
    {
        $this->authorize('create', [Ticket::class, $projecte]);
        $this->authorize('view', $ticket);

        // Els tickets tancats no poden tenir tickets fills
        if ($ticket->estat === 'TANCAT') {
            return redirect()
                ->route('projectes.tickets.show', compact('projecte', 'ticket'))
                ->with('error', 'No pots crear un ticket fill d\'un ticket tancat.');
        }

        $user = Auth::user();
        $ticketPare = $ticket;

        return view('tickets.form', compact('projecte', 'user', 'ticketPare'));
    }

	public function store(StoreTicketRequest $request, Projecte $projecte)
	{
		$this->authorize('create', [Ticket::class, $projecte]);

        if ($request->validated()) {
            // Por si llega aqui de alguna forma que no se pueda crear un ticket de un padre cerrado
            $ticketPareId = $request->input('ticket_pare_id');
            if ($ticketPareId) {
                $ticketPare = Ticket::find($ticketPareId);
                if ($ticketPare && $ticketPare->estat === 'TANCAT') {
                    return redirect()
                        ->back()
                        ->with('error', 'No pots crear un ticket fill d\'un ticket tancat.')
                        ->withInput();
                }
            }

            $ticket = Ticket::create([
                'projecte_id' => $projecte->id,
                'ticket_pare_id' => $request->input('ticket_pare_id') ?: null,
                'creador_id' => Auth::id(),
                'codi_ticket' => Ticket::generarCodi($projecte->id),
                'titol' => $request->input('titol'),
                'descripcio' => $request->input('descripcio'),
                'estat' => 'NOU',
            ]);
		} else {
			return redirect()->route('projectes.tickets.create', $projecte);
        }

		return redirect()
			->route('projectes.tickets.index', $projecte)
			->with('success', 'Ticket creat correctament: ' . $ticket->codi_ticket);
	}

    public function show(Projecte $projecte, Ticket $ticket)
    {
        $this->authorize('view', $ticket);

        $ticket->load([
            'projecte',
            'creador',
            'comentaris.user',
            'assignatA',
            'registresTemps.user',
            'pare',
            'fills.creador',
            'fills.registresTemps',
        ]);
        $ticket->loadSum('registresTemps as hores', 'hores_treballades');

        $availableDevelopers = [];
        if (in_array(Auth::user()->rol, ['ADMIN', 'GESTOR'], true)) {
            $availableDevelopers = $projecte->projecte_user()
                ->where('rol', 'DESENVOLUPADOR')
                ->orderBy('name')
                ->get();
        }

        return view('tickets.show', compact('projecte', 'ticket', 'availableDevelopers'));
    }

    public function edit(Projecte $projecte, Ticket $ticket)
    {
		$this->authorize('update', $ticket);

		$user = $ticket->creador;

		return view('tickets.form', compact('projecte', 'ticket', 'user'));
    }

	public function update(UpdateTicketRequest $request, Projecte $projecte, Ticket $ticket)
	{
		$this->authorize('update', $ticket);

		if($request->validated()) {
            $ticket->titol = $request->input('titol');
            $ticket->descripcio = $request->input('descripcio');
            // L'estat no es canvia des d'edit per evitar saltar el workflow.
            $ticket->update();
        } else {
            return redirect()->route('projectes.tickets.edit', compact('projecte', 'ticket'));
        }

		return redirect()
			  ->route('projectes.tickets.show', compact('projecte', 'ticket'))
			->with('success', 'Ticket actualitzat correctament!');
	}

    public function canviarEstat(Request $request, Projecte $projecte, Ticket $ticket)
    {
		$this->authorize('update', $ticket);

        $newEstat = $request->validate([
            'estat' => 'required|in:NOU,ASSIGNAT,EN_PROGRES,EN_REVISIO,TANCAT',
        ])['estat'];
        $currentEstat = $ticket->estat;
        $user = Auth::user();

        $validTransitions = [
            'NOU' => ['ASSIGNAT'],
            'ASSIGNAT' => ['EN_PROGRES'],
            'EN_PROGRES' => ['EN_REVISIO'],
            'EN_REVISIO' => ['TANCAT'],
            'TANCAT' => [],
        ];

        if (!in_array($newEstat, $validTransitions[$currentEstat] ?? [], true)) {
            return redirect()->back()->with('error', 'La transicio no es valida. No es pot saltar passos.');
        }

        if ($newEstat === 'TANCAT' && $ticket->fills()->where('estat', '!=', 'TANCAT')->exists()) {
            return redirect()->back()->with('error', 'No pots tancar el pare si hi ha fills no tancats.');
        }

        $isAssignedDev = $user->rol === 'DESENVOLUPADOR' && (int) $ticket->assignat_a === (int) $user->id;

        $allowedByRole = false;

        switch (true) {
            case ($currentEstat === 'ASSIGNAT' && $newEstat === 'EN_PROGRES'):
            case ($currentEstat === 'EN_PROGRES' && $newEstat === 'EN_REVISIO'):
                $allowedByRole = $isAssignedDev;
                break;

            case ($currentEstat === 'EN_REVISIO' && $newEstat === 'TANCAT'):
                $allowedByRole = in_array($user->rol, ['ADMIN', 'GESTOR'], true);
                break;
        }

        if (!$allowedByRole) {
            return redirect()->back()->with('error', 'No tens permis per fer aquest canvi d\'estat.');
        }

        $ticket->estat = $newEstat;
        $ticket->save();

        return redirect()->route('projectes.tickets.show', compact('projecte', 'ticket'))
            ->with('success', 'Estat del ticket actualitzat correctament!');
    }

    public function assignDeveloper(Request $request, Projecte $projecte, Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $developer = $projecte->projecte_user()
            ->where('users.id', $validated['user_id'])
            ->where('rol', 'DESENVOLUPADOR')
            ->first();

        if (!$developer) {
            return redirect()
                ->route('projectes.tickets.show', compact('projecte', 'ticket'))
                ->with('error', 'Nomes pots assignar desenvolupadors del mateix projecte.');
        }

        $ticket->assignat_a = $developer->id;

        // Workflow: quan s'assigna dev, NOU -> ASSIGNAT.
        if ($ticket->estat === 'NOU') {
            $ticket->estat = 'ASSIGNAT';
        }

        $ticket->save();

        return redirect()
            ->route('projectes.tickets.show', compact('projecte', 'ticket'))
            ->with('success', 'Ticket assignat correctament.');
    }

    public function unassignDeveloper(Projecte $projecte, Ticket $ticket)
    {
        $this->authorize('update', $ticket);

        $ticket->assignat_a = null;
        $ticket->save();

        return redirect()
            ->route('projectes.tickets.show', compact('projecte', 'ticket'))
            ->with('success', 'Assignacio eliminada correctament.');
    }
}
