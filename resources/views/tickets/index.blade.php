<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tickets - {{ $projecte->codi_projecte }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
@php
    $estatBadge = [
        'NOU' => 'secondary',
        'ASSIGNAT' => 'primary',
        'EN_PROGRES' => 'info',
        'EN_REVISIO' => 'warning',
        'TANCAT' => 'success',
    ];
@endphp
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1">Tickets del projecte</h1>
            <p class="text-muted mb-0">{{ $projecte->codi_projecte }} - {{ $projecte->nom }}</p>
        </div>
        <div class="d-flex gap-2">
            @can('create', [App\Models\Ticket::class, $projecte])
                <a href="{{ route('projectes.tickets.create', $projecte) }}" class="btn btn-success">Crear ticket</a>
            @endcan
            <a href="{{ route('projectes.show', $projecte) }}" class="btn btn-secondary">← Tornar al projecte</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Llistat de tickets</h5>
            <span class="badge bg-dark">{{ $tickets->total() }}</span>
        </div>
        <div class="card-body p-0">
            @if($tickets->count())
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                        <tr>
                            <th class="px-3">ID</th>
                            <th>Codi</th>
                            <th>Titol</th>
                            <th>Estat</th>
                            <th>Creador</th>
                            <th>Hores totals</th>
                            <th class="pe-3">Creat</th>
                            <th class="pe-3">Accions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($tickets as $ticket)
                            <tr>
                                <td class="px-3">{{ $ticket->id }}</td>
                                <td>
                                    <a href="{{ route('projectes.tickets.show', [$projecte, $ticket]) }}"><strong>{{ $ticket->codi_ticket }}</strong></a>
                                </td>
                                <td>{{ $ticket->titol }}</td>
                                <td>
                                    <span class="badge bg-{{ $estatBadge[$ticket->estat] ?? 'dark' }}">{{ $ticket->estat }}</span>
                                </td>
                                <td>{{ $ticket->creador?->name ?? '-' }}</td>
                                <td>{{ number_format((float) ($ticket->hores ?? 0), 2) }}h</td>
                                <td class="pe-3">{{ $ticket->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="pe-3">
                                    <a href="{{ route('projectes.tickets.show', [$projecte, $ticket]) }}" class="btn btn-sm btn-info">Veure</a>
                                    @can('update', $ticket)
                                        <a href="{{ route('projectes.tickets.edit', [$projecte, $ticket]) }}" class="btn btn-sm btn-warning">Editar</a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center py-4 mb-0">Aquest projecte encara no te tickets.</p>
            @endif
        </div>
    </div>

    @if($tickets->hasPages())
        <div class="mt-3">
            {{ $tickets->links() }}
        </div>
    @endif
</div>
</body>
</html>

