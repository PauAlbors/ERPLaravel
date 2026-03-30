<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projecte: {{ $projecte->codi_projecte }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4" style="background:#f8f9fa;">
@php
    $statusColors = [
        'PLANIFICACIO' => '#ffc107',
        'EN_CURS' => '#0d6efd',
        'PAUSAT' => '#6c757d',
        'FINALIZAT' => '#198754',
        'CANCELAT' => '#dc3545',
    ];
@endphp

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1">{{ $projecte->nom }}</h1>
            <p class="text-muted mb-0">{{ $projecte->codi_projecte }}</p>
        </div>
        <span class="badge" style="background:{{ $statusColors[$projecte->estat] ?? '#6c757d' }};padding:10px 14px;font-size:0.9rem;">
            {{ ucfirst(str_replace('_', ' ', $projecte->estat)) }}
        </span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header"><strong>Dades del projecte</strong></div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr><td style="width:220px;"><strong>Descripcio</strong></td><td>{{ $projecte->descripcio ?: '-' }}</td></tr>
                        <tr>
                            <td><strong>Client</strong></td>
                            <td>
                                @can('view', $projecte->client)
                                    <a href="{{ route('clients.show', $projecte->client) }}">{{ $projecte->client->nom }}</a>
                                @else
                                    {{ $projecte->client->nom }}
                                @endcan
                            </td>
                        </tr>
                        <tr><td><strong>Gestor</strong></td><td>{{ $projecte->gestor->name ?? '-' }}</td></tr>
                        <tr><td><strong>Hores estimades</strong></td><td>{{ $projecte->pressupost_hores_estimades }}h</td></tr>
                        <tr><td><strong>Hores reals</strong></td><td>{{ number_format((float) ($projecte->pressupost_hores_reals ?? 0), 2) }}h</td></tr>
                        <tr><td><strong>Data inici</strong></td><td>{{ $projecte->data_inici ? $projecte->data_inici->format('d/m/Y') : '-' }}</td></tr>
                        <tr><td><strong>Data fi prevista</strong></td><td>{{ $projecte->data_fi_prevista ? $projecte->data_fi_prevista->format('d/m/Y') : '-' }}</td></tr>
                        <tr><td><strong>Data fi real</strong></td><td>{{ $projecte->data_fi_real ? $projecte->data_fi_real->format('d/m/Y') : '-' }}</td></tr>
                    </table>
                </div>
            </div>

            @can('update', $projecte)
                <div class="card">
                    <div class="card-header"><strong>Canviar estat</strong></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('projectes.canviarEstat', $projecte) }}" class="d-flex gap-2">
                            @csrf
                            <select name="estat" class="form-select" style="max-width:280px;">
                                @foreach(['PLANIFICACIO', 'EN_CURS', 'PAUSAT', 'FINALIZAT', 'CANCELAT'] as $status)
                                    <option value="{{ $status }}" @selected($projecte->estat == $status)>
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary">Guardar estat</button>
                        </form>
                    </div>
                </div>
            @endcan
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header"><strong>Accions</strong></div>
                <div class="card-body d-grid gap-2">
                    @can('update', $projecte)
                        <a href="{{ route('projectes.edit', $projecte) }}" class="btn btn-warning">Editar projecte</a>
                    @endcan
                    @can('create', [App\Models\Ticket::class, $projecte])
                        <a href="{{ route('projectes.tickets.create', $projecte) }}" class="btn btn-primary">Crear ticket</a>
                    @endcan
                    <a href="{{ route('projectes.tickets.index', $projecte) }}" class="btn btn-success">Veure tickets</a>
                    @can('viewAny', App\Models\Projecte::class)
                        <a href="{{ route('projectes.index') }}" class="btn btn-secondary">Tornar a projectes</a>
                    @endcan
                </div>
            </div>

            <div class="card">
                <div class="card-header"><strong>Equip de desenvolupament</strong></div>
                <div class="card-body">
                    @if($assignedDevelopers->isEmpty())
                        <p class="text-muted mb-3">Sense desenvolupadors assignats.</p>
                    @else
                        <ul class="list-group mb-3">
                            @foreach($assignedDevelopers as $developer)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>{{ $developer->name }}</span>
                                    @if(auth()->user()->rol === 'GESTOR')
                                        <form method="POST" action="{{ route('projectes.equip.remove', $projecte) }}">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="user_id" value="{{ $developer->id }}">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Treure</button>
                                        </form>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if(auth()->user()->rol === 'GESTOR')
                        <form method="POST" action="{{ route('projectes.equip.assign', $projecte) }}">
                            @csrf
                            <label for="user_id" class="form-label"><strong>Afegir desenvolupador</strong></label>
                            <select id="user_id" name="user_id" class="form-select mb-2">
                                <option value="">Selecciona un desenvolupador</option>
                                @foreach($availableDevelopers as $developer)
                                    <option value="{{ $developer->id }}">{{ $developer->name }} ({{ $developer->email }})</option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="text-danger mb-2">{{ $message }}</div>
                            @enderror
                            <button type="submit" class="btn btn-primary w-100">Afegir a l'equip</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
