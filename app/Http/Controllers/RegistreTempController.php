<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistreTempsRequest;
use App\Http\Requests\UpdateRegistreTempsRequest;
use App\Models\Projecte;
use App\Models\RegistreTemps;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class RegistreTempController extends Controller
{
    public function store(StoreRegistreTempsRequest $request, Projecte $projecte, Ticket $ticket)
    {
        $this->authorize('create', [RegistreTemps::class, $ticket]);

        if ($request->validated()){
            $hoursAlreadyLogged = RegistreTemps::query()
                ->where('ticket_id', $ticket->id)
                ->whereDate('data', $request->input('data'))
                ->sum('hores_treballades');

            if (($hoursAlreadyLogged + (float) $request->input('hores_treballades')) > 12) {
                return redirect()
                    ->route('projectes.tickets.show', compact('projecte', 'ticket'))
                    ->with('error', 'No es poden superar 12 hores al dia per ticket');
            }

            RegistreTemps::create([
                'ticket_id' => $ticket->id,
                'user_id' => Auth::id(),
                'data' => $request->input('data'),
                'hores_treballades' => $request->input('hores_treballades'),
                'descripcio_treball' => $request->input('descripcio_treball'),
            ]);

            $projecte->increment('pressupost_hores_reals', (float) $request->input('hores_treballades'));

            return redirect()
                ->route('projectes.tickets.show', compact('projecte', 'ticket'))
                ->with('success', 'Registre de temps creat correctament!');
        } else {
            return redirect()
                ->route('projectes.tickets.show', compact('projecte', 'ticket'))
                ->with('error', 'Error al crear el registre!');
        }
    }

    public function delete(Projecte $projecte, Ticket $ticket, RegistreTemps $registresTemp)
    {
        $this->authorize('delete', $registresTemp);

        $deletedHours = (float) $registresTemp->hores_treballades;
        $registresTemp->delete();

        $projectCurrentHours = (float) ($projecte->pressupost_hores_reals ?? 0);
        $projecte->pressupost_hores_reals = max(0, $projectCurrentHours - $deletedHours);
        $projecte->save();

        return redirect()
            ->route('projectes.tickets.show', compact('projecte', 'ticket'))
            ->with('success', 'Registre de temps eliminat correctament!');
    }

    public function edit(Projecte $projecte, Ticket $ticket, RegistreTemps $registresTemp)
    {
        $this->authorize('update', $registresTemp);

        return view('registres_temps.form', compact('projecte', 'ticket', 'registresTemp'));
    }

    public function update(UpdateRegistreTempsRequest $request, Projecte $projecte, Ticket $ticket, RegistreTemps $registresTemp)
    {
        $this->authorize('update', $registresTemp);

        if ($request->validated()) {
            $hoursAlreadyLogged = RegistreTemps::query()
                ->where('ticket_id', $ticket->id)
                ->whereDate('data', $request->input('data'))
                ->where('id', '!=', $registresTemp->id)
                ->sum('hores_treballades');

            if (($hoursAlreadyLogged + (float) $request->input('hores_treballades')) > 12) {
                return redirect()
                    ->route('projectes.tickets.registres-temps.edit', compact('projecte', 'ticket', 'registresTemp'))
                    ->with('error', 'No es poden superar 12 hores al dia per ticket')
                    ->withInput();
            }

            $oldHours = (float) $registresTemp->hores_treballades;
            $newHours = (float) $request->input('hores_treballades');

            $registresTemp->update([
                'data' => $request->input('data'),
                'hores_treballades' => $newHours,
                'descripcio_treball' => $request->input('descripcio_treball'),
            ]);

            $delta = $newHours - $oldHours;
            $projectCurrentHours = (float) ($projecte->pressupost_hores_reals ?? 0);
            $projecte->pressupost_hores_reals = max(0, $projectCurrentHours + $delta);
            $projecte->save();

            return redirect()
                ->route('projectes.tickets.show', compact('projecte', 'ticket'))
                ->with('success', 'Registre de temps actualitzat correctament!');
        } else {
            return redirect()
                ->route('projectes.tickets.show', compact('projecte', 'ticket'))
                ->with('error', 'Error en el formulari!');
        }
    }
}
