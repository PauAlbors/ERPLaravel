<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;

class ClientController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Client::class);

        // Filtrado por abast según rol
        $user = auth()->user();
        $query = match ($user->rol) {
            'ADMIN', 'GESTOR' => Client::query(),
            default => Client::query()->whereRaw('0 = 1'),
        };

        $clients = $query->orderBy('id')->paginate(10);

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        $this->authorize('create', Client::class);

        $client = new Client();  // exists = false
        return view('clients.form', compact('client'));
    }

    public function store(StoreClientRequest $request)
    {
        $this->authorize('create', Client::class);

        if ($request->validated()) {
            $client = Client::create($request->validated());
        }
        else return redirect()->route('clients.create');

        return redirect()->route('clients.show', $client)->with('success', 'Client creat correctament!');
    }

    public function show(Client $client)
    {
        $this->authorize('view', $client);

        $client->load(['projectes']);
        return view('clients.show',  compact('client'));
    }

    public function edit(Client $client)
    {
        $this->authorize('update', $client);

        return view('clients.form', compact('client'));
    }

    public function update(UpdateClientRequest $request, Client $client)
    {
        $this->authorize('update', $client);

        if ($request->validated()) {
            $client->update($request->validated());
        }
        else return redirect()->route('clients.edit', ['client' => $client]);

        return redirect()->route('clients.show', $client)->with('success', 'Client actualitzat correctament!');
    }

    // No es una pagina?
    public function projectes(Client $client)
    {
        return $client->projectes()->get();
    }

    public function toggleActiu(Client $client)
    {
        $this->authorize('update', $client);

        $client->actiu = !$client->actiu;
        $client->save();
        return redirect()->route('clients.show', $client)
            ->with('success', 'Estat del client actualitzat correctament!');
    }
}
