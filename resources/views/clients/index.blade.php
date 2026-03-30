<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Llistat Clients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Llistat Clients</h1>
        @can('create', App\Models\Client::class)
            <a href="{{ route('clients.create') }}" class="btn btn-primary">Afegir Client</a>
        @endcan
    </div>

    @if (session('success'))
        <div style="color: green; background: #efe; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                    <tr>
                        <th>Nom</th>
                        <th>CIF</th>
                        <th>Email</th>
                        <th>Telèfon</th>
                        <th>Nº Projectes</th>
                        <th>Actiu</th>
                        <th>Accions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td>{{ $client->nom }}</td>
                            <td><strong>{{ $client->cif }}</strong></td>
                            <td>{{ $client->email_contacte }}</td>
                            <td>{{ $client->telefon ?? '-' }}</td>
                            <td>{{ $client->projectes_count ?? 0 }}</td>
                            <td>
                                @if($client->actiu)
                                    <span style="background: #28a745; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px;">Actiu</span>
                                @else
                                    <span style="background: #6c757d; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px;">Inactiu</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('clients.show', $client) }}" style="color: #007bff; margin-right: 10px;">Veure</a>
                                @can('update', $client)
                                    <a href="{{ route('clients.edit', $client) }}" style="color: #ffc107;">Editar</a>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: #6c757d;">
                                No hi ha clients.
                                @can('create', App\Models\Client::class)
                                    <a href="{{ route('clients.create') }}">Crea el primer!</a>
                                @endcan
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Paginació --}}
            @if($clients->hasPages())
                <div style="margin-top: 20px;">
                    {{ $clients->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>

    <div style="margin-top: 30px;">
        <a href="{{ route('dashboard') }}" style="color: #007bff;">
            → Inici
        </a>
    </div>
</div>
</body>
</html>
