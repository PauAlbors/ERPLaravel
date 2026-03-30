<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket: {{ $ticket->codi_ticket }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
@php
    $colors = [
        'NOU' => '#6c757d',
        'ASSIGNAT' => '#0d6efd',
        'EN_PROGRES' => '#0dcaf0',
        'EN_REVISIO' => '#ffc107',
        'TANCAT' => '#198754',
    ];
@endphp
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ $ticket->codi_ticket }}</h1>
        <div>
            <span style="background:{{ $colors[$ticket->estat] ?? '#212529' }};color:white;padding:6px 14px;border-radius:20px;font-weight:bold;">
                {{ $ticket->estat }}
            </span>
        </div>
    </div>

    @if (session('success'))
        <div style="color:green;background:#efe;padding:10px;border-radius:5px;margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="color:red;background:#fee;padding:10px;border-radius:5px;margin-bottom:20px;">
            {{ session('error') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header"><h3>Dades del Ticket</h3></div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td style="width:180px;font-weight:bold;">Codi:</td>
                            <td>{{ $ticket->codi_ticket }}</td>
                        </tr>
                        <tr>
                            <td>Titol:</td>
                            <td>{{ $ticket->titol }}</td>
                        </tr>
                        <tr>
                            <td>Descripcio:</td>
                            <td>{{ $ticket->descripcio ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Estat:</td>
                            <td>{{ $ticket->estat }}</td>
                        </tr>
                        <tr>
                            <td>Projecte:</td>
                            <td>
                                <a href="{{ route('projectes.show', $ticket->projecte) }}" style="color:#007bff;">
                                    {{ $ticket->projecte->codi_projecte ?? '-' }}
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>Creador:</td>
                            <td>{{ $ticket->creador->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Assignat a:</td>
                            <td>{{ $ticket->assignatA->name ?? '-' }}</td>
                        </tr>
                        @if($ticket->pare)
                            <tr>
                                <td>Ticket pare:</td>
                                <td>
                                    <a href="{{ route('projectes.tickets.show', [$projecte, $ticket->pare]) }}" style="color:#007bff;">
                                        {{ $ticket->pare->codi_ticket }}
                                    </a>
                                </td>
                            </tr>
                        @endif
                        <tr>
                            <td>Hores totals:</td>
                            <td>{{ number_format((float) ($ticket->hores ?? 0), 2) }}h</td>
                        </tr>
                        <tr>
                            <td>Creat:</td>
                            <td>{{ $ticket->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Actualitzat:</td>
                            <td>{{ $ticket->updated_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @can('update', $ticket)
                <div class="card">
                    <div class="card-header"><h5>Canviar Estat</h5></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('projectes.tickets.canviarEstat', [$ticket->projecte, $ticket]) }}" class="d-flex gap-2">
                            @csrf
                            <select name="estat" style="padding:8px;border:1px solid #ddd;border-radius:4px;flex:1;">
                                @foreach(['NOU', 'ASSIGNAT', 'EN_PROGRES', 'EN_REVISIO', 'TANCAT'] as $estat)
                                    <option value="{{ $estat }}" {{ $ticket->estat === $estat ? 'selected' : '' }}>
                                        {{ $estat }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" style="background:#0d6efd;color:white;padding:8px 16px;border:none;border-radius:4px;cursor:pointer;">
                                Canviar
                            </button>
                        </form>
                    </div>
                </div>
            @endcan

            @if($ticket->fills->isNotEmpty())
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Tickets fills</h5>
                        <span class="badge bg-dark">{{ $ticket->fills->count() }}</span>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Codi</th>
                                    <th>Titol</th>
                                    <th>Estat</th>
                                    <th>Creador</th>
                                    <th>Hores totals</th>
                                    <th>Creat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ticket->fills->sortByDesc('created_at') as $fill)
                                    <tr>
                                        <td>
                                            <a href="{{ route('projectes.tickets.show', [$projecte, $fill]) }}"><strong>{{ $fill->codi_ticket }}</strong></a>
                                        </td>
                                        <td>{{ $fill->titol }}</td>
                                        <td>{{ $fill->estat }}</td>
                                        <td>{{ $fill->creador->name ?? '-' }}</td>
                                        <td>{{ number_format((float) $fill->registresTemps->sum('hores_treballades'), 2) }}h</td>
                                        <td>{{ $fill->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="card mt-4" id="comentaris">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Comentaris</h5>
                    <span class="badge bg-dark">{{ $ticket->comentaris->count() }}</span>
                </div>
                <div class="card-body">
                    @if($ticket->comentaris->count())
                        @foreach($ticket->comentaris->sortByDesc('data') as $comentari)
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <strong>{{ $comentari->user->name ?? 'Usuari desconegut' }}</strong>
                                    <div class="d-flex align-items-center gap-2">
                                        <small class="text-muted">{{ $comentari->data?->format('d/m/Y H:i') ?? '-' }}</small>
                                        @can('delete', $comentari)
                                            <form method="POST" action="{{ route('projectes.tickets.comentaris.destroy', [$ticket->projecte, $ticket, $comentari]) }}" onsubmit="return confirm('Segur que vols eliminar aquest comentari?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Borrar</button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>
                                <div>{{ $comentari->contingut }}</div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted mb-0">Aquest ticket encara no te comentaris.</p>
                    @endif
                </div>
            </div>

            @can('create', [App\Models\Comentari::class, $ticket])
                <div class="card mt-3">
                    <div class="card-header"><h5 class="mb-0">Afegir comentari</h5></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('projectes.tickets.comentaris.store', [$ticket->projecte, $ticket]) }}">
                            @csrf
                            <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                            <div class="mb-3">
                                <textarea
                                    id="contingut"
                                    name="contingut"
                                    rows="4"
                                    class="form-control @error('contingut') is-invalid @enderror"
                                    placeholder="Escriu el comentari..."
                                    required
                                >{{ old('contingut') }}</textarea>
                                @error('contingut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-success">Afegir</button>
                        </form>
                    </div>
                </div>
            @endcan
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header"><h5>Accions</h5></div>
                <div class="card-body">
                    @can('update', $ticket)
                        <a href="{{ route('projectes.tickets.edit', [$ticket->projecte, $ticket]) }}" class="btn btn-warning w-100 mb-2">Editar Ticket</a>
                    @endcan
                    @can('create', [App\Models\Ticket::class, $projecte])
                        <a href="{{ route('projectes.tickets.fills.create', [$projecte, $ticket]) }}" class="btn btn-success w-100 mb-2">Crear ticket fill</a>
                    @endcan
                    <a href="#comentaris" class="btn btn-secondary w-100 mb-2">Veure Comentaris</a>
                    <a href="{{ route('projectes.show', $ticket->projecte) }}" class="btn btn-info w-100 mb-2">Veure Projecte</a>
                    <a href="{{ route('projectes.tickets.index', $ticket->projecte) }}" class="btn btn-primary w-100">Llistat Tickets</a>
                </div>
            </div>

            @if(in_array(auth()->user()->rol, ['ADMIN', 'GESTOR'], true))
                <div class="card mt-4">
                    <div class="card-header"><h5 class="mb-0">Assignacio</h5></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('projectes.tickets.assignar', [$projecte, $ticket]) }}" class="mb-3">
                            @csrf
                            <label for="user_id" class="form-label"><strong>Assignar desenvolupador</strong></label>
                            <select id="user_id" name="user_id" class="form-select mb-2 @error('user_id') is-invalid @enderror" required>
                                <option value="">Selecciona un desenvolupador</option>
                                @foreach($availableDevelopers as $developer)
                                    <option value="{{ $developer->id }}" @selected((int) old('user_id', $ticket->assignat_a) === (int) $developer->id)>
                                        {{ $developer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <button type="submit" class="btn btn-primary w-100">Assignar</button>
                        </form>

                        @if($ticket->assignat_a)
                            <form method="POST" action="{{ route('projectes.tickets.desassignar', [$projecte, $ticket]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100">Treure assignacio</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif

            @can('create', [App\Models\RegistreTemps::class, $ticket])
                <div class="card mt-4">
                    <div class="card-header"><h5 class="mb-0">Registrar Temps</h5></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('projectes.tickets.registres-temps.store', [$projecte, $ticket]) }}">
                            @csrf

                            <div class="mb-3">
                                <label for="data" class="form-label"><strong>Data</strong></label>
                                <input
                                    id="data"
                                    name="data"
                                    type="date"
                                    class="form-control @error('data') is-invalid @enderror"
                                    value="{{ old('data', now()->toDateString()) }}"
                                    max="{{ now()->toDateString() }}"
                                    required
                                >
                                @error('data')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="hores_treballades" class="form-label"><strong>Hores</strong></label>
                                <input
                                    id="hores_treballades"
                                    name="hores_treballades"
                                    type="number"
                                    class="form-control @error('hores_treballades') is-invalid @enderror"
                                    value="{{ old('hores_treballades') }}"
                                    required
                                >
                                @error('hores_treballades')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="descripcio_treball" class="form-label"><strong>Descripcio</strong></label>
                                <textarea
                                    id="descripcio_treball"
                                    name="descripcio_treball"
                                    rows="4"
                                    class="form-control @error('descripcio_treball') is-invalid @enderror"
                                    required
                                >{{ old('descripcio_treball') }}</textarea>
                                @error('descripcio_treball')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success w-100">Guardar registre</button>
                        </form>
                    </div>
                </div>
            @endcan

            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Registres de Temps</h5>
                    <span class="badge bg-dark">{{ $ticket->registresTemps->count() }}</span>
                </div>
                <div class="card-body p-0">
                    @if($ticket->registresTemps->isNotEmpty())
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Hores</th>
                                    <th>Descripcio</th>
                                    <th>Creat per</th>
                                    <th>Accions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ticket->registresTemps->sortByDesc('data') as $registre)
                                    <tr>
                                        <td>{{ $registre->data?->format('d/m/Y') ?? '-' }}</td>
                                        <td>{{ $registre->hores_treballades }}</td>
                                        <td>{{ $registre->descripcio_treball }}</td>
                                        <td>{{ $registre->user->name ?? '-' }}</td>
                                        <td>
                                            @can('update', $registre)
                                                <a href="{{ route('projectes.tickets.registres-temps.edit', [$projecte, $ticket, $registre]) }}" class="btn btn-sm btn-warning">Editar</a>
                                            @endcan
                                            @can('delete', $registre)
                                                <form method="POST" action="{{ route('projectes.tickets.registres-temps.delete', [$projecte, $ticket, $registre]) }}" onsubmit="return confirm('Segur que vols eliminar aquest registre?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Borrar</button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted mb-0 p-3">Encara no hi ha registres de temps en aquest ticket.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

