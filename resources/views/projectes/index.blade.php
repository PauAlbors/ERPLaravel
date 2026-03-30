<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Llistat Projectes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Llistat Projectes</h1>
        @can('create', App\Models\Projecte::class)
            <a href="{{ route('projectes.create') }}" class="btn btn-primary">Nou Projecte</a>
        @endcan
    </div>

    @if (session('success'))
        <div style="color: green; background: #efe; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="" class="row g-3 mb-3">
        <div class="col-md-4">
            <select name="client_id" class="form-select">
                <option value="">Tots els clients</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>{{ $client->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <select name="estat" class="form-select">
                <option value="">Tots els estats</option>
                @foreach($estats as $estat)
                    <option value="{{ $estat }}" {{ request('estat') == $estat ? 'selected' : '' }}>{{ ucfirst(strtolower(str_replace('_',' ',$estat))) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary w-100">Filtrar</button>
        </div>
    </form>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                <tr>
                    <th>Codi</th>
                    <th>Nom</th>
                    <th>Client</th>
                    <th>Estat</th>
                    <th>Gestor</th>
                    <th>Inici</th>
                    <th>Fi prevista</th>
                    <th>Hores</th>
                    <th>Accions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($projectes as $projecte)
                    <tr>
                        <td><strong>{{ $projecte->codi_projecte }}</strong></td>
                        <td>{{ $projecte->nom }}</td>
                        <td>{{ $projecte->client->nom ?? '-' }}</td>
                        <td>
                            @php $colors = ['PLANIFICACIO'=>'#ffc107', 'EN_CURS'=>'#0d6efd', 'PAUSAT'=>'#6c757d', 'FINALIZAT'=>'#198754', 'CANCELAT'=>'#dc3545']; @endphp
                            <span style="background: {{ $colors[$projecte->estat] ?? '#6c757d' }}; color: white; padding: 4px 8px; border-radius: 12px; font-size: 12px;">
                                {{ ucfirst(strtolower(str_replace('_',' ',$projecte->estat))) }}
                            </span>
                        </td>
                        <td>{{ $projecte->gestor->name ?? '-' }}</td>
                        <td>{{ $projecte->data_inici ? \Carbon\Carbon::parse($projecte->data_inici)->format('d/m/Y') : '-' }}</td>
                        <td>{{ $projecte->data_fi_prevista ? \Carbon\Carbon::parse($projecte->data_fi_prevista)->format('d/m/Y') : '-' }}</td>
                        <td>{{ $projecte->pressupost_hores_estimades }}h</td>
                        <td>
                            <a href="{{ route('projectes.show', $projecte) }}" style="color: #007bff;">Veure</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 40px; color: #6c757d;">
                            No hi ha projectes.
                            @can('create', App\Models\Projecte::class)
                                <a href="{{ route('projectes.create') }}">Crea el primer!</a>
                            @endcan
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            @if($projectes->hasPages())
                <div style="margin-top: 20px;">
                    {{ $projectes->appends(request()->query())->links() }}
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
