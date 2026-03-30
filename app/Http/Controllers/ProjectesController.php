<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjecteRequest;
use App\Http\Requests\UpdateProjecteRequest;
use App\Models\Client;
use App\Models\Projecte;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectesController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Projecte::class);

        $clients = Client::orderBy('nom')->get();
        $estats = ['PLANIFICACIO', 'EN_CURS', 'PAUSAT', 'FINALIZAT', 'CANCELAT'];

        // Filtrado per abast segons rol
        $user = Auth::user();
        $query = match ($user->rol) {
            'ADMIN' => Projecte::query(),
            'GESTOR' => Projecte::where('gestor_id', $user->id),
            'DESENVOLUPADOR' => Projecte::whereHas('projecte_user', fn($q) => $q->where('user_id', $user->id)),
            'CLIENT' => Projecte::where('client_id', $user->client_id),
            default => Projecte::query()->whereRaw('0 = 1'),
        };

        $query = $query->with(['client', 'gestor']);

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }
        if ($request->filled('estat')) {
            $query->where('estat', $request->estat);
        }
        $projectes = $query->orderByDesc('created_at')->paginate(10)->withQueryString();
        return view('projectes.index', compact('projectes', 'clients', 'estats'));
    }
    public function create()
    {
        $this->authorize('create', Projecte::class);

        $clients = Client::where('actiu', true)->get();
        $gestor = Auth::user();
        return view('projectes.form', compact('clients', 'gestor'));
    }

    public function store(StoreProjecteRequest $request)
    {
        $this->authorize('create', Projecte::class);

        if ($request->validated()) {
            $activeClientExists = Client::query()
                ->where('id',  $request->input('client_id'))
                ->where('actiu', true)
                ->exists();

            if (!$activeClientExists) {
                return redirect()
                    ->route('projectes.create')
                    ->withErrors(['client_id' => 'El client seleccionat esta inactiu.'])
                    ->withInput();
            }

            $projecte = Projecte::create([
                'client_id' => $request->input('client_id'),
                'gestor_id' => Auth::id(),
                'nom' => $request->input('nom'),
                'descripcio' => $request->input('descripcio'),
                'estat' => $request->input('estat'),
                'data_inici' => $request->input('data_inici'),
                'data_fi_prevista' => $request->input('data_fi_prevista'),
                'pressupost_hores_estimades' => $request->input('pressupost_hores_estimades'),
                'codi_projecte' => Projecte::generarCodi(),
            ]);

            $projecte->configuracioProjecte()->create();
        } else {
            return redirect()->route('projectes.create');
        }

        return redirect()->route('projectes.show', $projecte)->with('success', 'Projecte creat correctament!');
    }

    public function show(Projecte $projecte) {
        $this->authorize('view', $projecte);

        $projecte->load(['client', 'gestor', 'projecte_user']);

        $assignedDevelopers = $projecte->projecte_user
            ->where('rol', 'DESENVOLUPADOR');

        $assignedDeveloperIds = $assignedDevelopers->pluck('id');

        if (Auth::user()->rol === 'GESTOR') {
            $availableDevelopers = User::query()
                ->where('rol', 'DESENVOLUPADOR')
                ->whereNotIn('id', $assignedDeveloperIds)
                ->orderBy('name')
                ->get();
        } else {
            $availableDevelopers = [];
        }

        return view('projectes.show', compact('projecte', 'assignedDevelopers', 'availableDevelopers'));
    }

    public function edit(Projecte $projecte) {
        $this->authorize('update', $projecte);

        $clients = Client::where('actiu', true)->get();
        $gestor = $projecte->gestor;
        $gestors = User::query()->where('rol', 'GESTOR')->orderBy('name')->get();
        return view('projectes.form', compact('projecte', 'clients', 'gestor', 'gestors'));
    }

    public function update(UpdateProjecteRequest $request, Projecte $projecte) {
        $this->authorize('update', $projecte);

        if ($request->validated()) {
            $projecte->gestor_id = $request->input('gestor_id');
            $projecte->nom = $request->input('nom');
            $projecte->descripcio = $request->input('descripcio');
            $projecte->estat = $request->input('estat');
            $projecte->data_inici = $request->input('data_inici');
            $projecte->data_fi_prevista = $request->input('data_fi_prevista');
            $projecte->data_fi_real = $request->input('data_fi_real');
            $projecte->pressupost_hores_estimades = $request->input('pressupost_hores_estimades');
            $projecte->pressupost_hores_reals = $request->input('pressupost_hores_reals');
            $projecte->update();
        } else {
            return redirect()->route('projectes.edit', ['projecte' => $projecte]);
        }

        return redirect()->route('projectes.show', $projecte)->with('success', 'Projecte actualitzat correctament!');
    }

    public function canviarEstat(Request $request, Projecte $projecte)
    {
        $this->authorize('update', $projecte);

        $newEstat = $request->validate([
            'estat' => 'required|in:PLANIFICACIO,EN_CURS,PAUSAT,FINALIZAT,CANCELAT'
        ])['estat'];
        $currentEstat = $projecte->estat;

        $validTransitions = [
            'PLANIFICACIO' => ['EN_CURS', 'CANCELAT'],
            'EN_CURS' => ['PAUSAT', 'FINALIZAT', 'CANCELAT'],
            'PAUSAT' => ['EN_CURS', 'CANCELAT'],
            'FINALIZAT' => ['CANCELAT'],
            'CANCELAT' => [],
        ];

        if (!in_array($newEstat, $validTransitions[$currentEstat] ?? [])) {
            return redirect()->back()->with('error', 'La transició no es vàlida');
        }

        if ($newEstat === 'EN_CURS' && !$projecte->data_inici) {
            $projecte->data_inici = now();
        }

        if ($newEstat === 'FINALIZAT' && !$projecte->data_fi_real) {
            $projecte->data_fi_real = now();
        }

        $projecte->estat = $newEstat;
        $projecte->save();

        return redirect()->route('projectes.show', $projecte)->with('success', 'Estat actualitzat correctament!');
    }

    public function assignDeveloper(Request $request, Projecte $projecte)
    {
        $this->authorize('view', $projecte);

        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $developer = User::query()
            ->where('id', $validated['user_id'])
            ->where('rol', 'DESENVOLUPADOR')
            ->first();

        if (!$developer) {
            return redirect()
                ->route('projectes.show', $projecte)
                ->with('error', 'Nomes es poden assignar usuaris amb rol DESENVOLUPADOR.');
        }

        $projecte->projecte_user()->syncWithoutDetaching([$developer->id]);

        return redirect()
            ->route('projectes.show', $projecte)
            ->with('success', 'Desenvolupador afegit correctament.');
    }

    public function removeDeveloper(Request $request, Projecte $projecte)
    {
        $this->authorize('view', $projecte);

        $validated = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $developer = User::query()
            ->where('id', $validated['user_id'])
            ->where('rol', 'DESENVOLUPADOR')
            ->first();

        if (!$developer) {
            return redirect()
                ->route('projectes.show', $projecte)
                ->with('error', 'Aquest usuari no es un desenvolupador.');
        }

        $projecte->projecte_user()->detach($developer->id);

        return redirect()
            ->route('projectes.show', $projecte)
            ->with('success', 'Desenvolupador tret del projecte correctament.');
    }

}
