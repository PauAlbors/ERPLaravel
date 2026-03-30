<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client: {{ $client->nom }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <h1>{{ $client->nom }}</h1>
    </div>

    @if (session('success'))
        <div style="color: green; background: #efe; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Dades del Client</h3>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td style="width: 150px; font-weight: bold;">CIF/NIF:</td>
                            <td><strong>{{ $client->cif }}</strong></td>
                        </tr>
                        <tr>
                            <td>Email:</td>
                            <td>{{ $client->email_contacte }}</td>
                        </tr>
                        <tr>
                            <td>Telèfon:</td>
                            <td>{{ $client->telefon ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Direcció:</td>
                            <td>{{ $client->direccio ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Actiu:</td>
                            <td>
                                @if($client->actiu)
                                    <span style="background: #28a745; color: white; padding: 4px 8px; border-radius: 12px;">Sí</span>
                                @else
                                    <span style="background: #dc3545; color: white; padding: 4px 8px; border-radius: 12px;">No</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Creat:</td>
                            <td>{{ $client->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Accions</h5>
                </div>
                <div class="card-body">
                    @can('update', $client)
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning w-100 mb-2">Editar Client</a>
                        @if($client->actiu)
                            <form action="{{ route('clients.toggleActiu', $client) }}" method="POST" class="mb-2">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-danger w-100">Desactivar Client</button>
                            </form>
                        @else
                            <form action="{{ route('clients.toggleActiu', $client) }}" method="POST" class="mb-2">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success w-100">Activar Client</button>
                            </form>
                        @endif
                    @endcan
                    @can('viewAny', App\Models\Client::class)
                            <a href="{{ route('clients.index') }}" class="btn btn-secondary w-100">← Llistat Clients</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5>Projectes ({{ $client->projectes->count() }})</h5>
        </div>
        <div class="card-body">
            @if($client->projectes->count())
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                        <tr>
                            <th>Codi</th>
                            <th>Nom</th>
                            <th>Estat</th>
                            <th>Gestor</th>
                            <th>Hores</th>
                            <th>Inici</th>
                            <th>Fi prevista</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($client->projectes as $p)
                            <tr>
                                <td><strong><a href="{{ route('projectes.show', $p) }}" class="text-decoration-none">{{ $p->codi_projecte }}</a></strong></td>
                                <td>{{ $p->nom, 20 }}</td>
                                <td>
                                    @php $colors = ['PLANIFICACIO'=>'#ffc107', 'EN_CURS'=>'#0d6efd', 'PAUSAT'=>'#6c757d', 'FINALIZAT'=>'#198754', 'CANCELAT'=>'#dc3545']; @endphp
                                    <span style="background: {{ $colors[$p->estat] ?? '#6c757d' }}; color: white; padding: 3px 8px; border-radius: 10px; font-size: 12px;">
                                            {{ ucfirst(str_replace('_', ' ', $p->estat)) }}
                                        </span>
                                </td>
                                <td>{{ $p->gestor->name ?? '-' }}</td>
                                <td>{{ $p->pressupost_hores_estimades }}h</td>
                                <td>{{ $p->data_inici ? \Carbon\Carbon::parse($p->data_inici)->format('d/m/Y') : '-' }}</td>
                                <td>{{ $p->data_fi_prevista ? \Carbon\Carbon::parse($p->data_fi_prevista)->format('d/m/Y') : '-' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p style="text-align: center; color: #6c757d; padding: 40px;">
                    Aquest client no té projectes assignats.
                </p>
            @endif
        </div>
    </div>
</div>
</body>
</html>
