<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ERP Projectes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4" style="background: #f8f9fa;">
<div class="container">

    {{-- Capçalera --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>ERP Projectes</h1>
            <p style="color:#6c757d;margin:0;">Benvingut, <strong>{{ Auth::user()->name }}</strong>!</p>
        </div>
        <div>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" style="background:#dc3545;color:white;padding:8px 16px;border:none;border-radius:4px;cursor:pointer;">
                    Tancar sessió
                </button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div style="color:green;background:#efe;padding:10px;border-radius:5px;margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Botons principals --}}
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card h-100" style="border-left: 5px solid #0d6efd;">
                <div class="card-body">
                    <h4>Clients</h4>
                    <div class="d-flex gap-2 flex-wrap">
                        @can('viewAny', App\Models\Client::class)
                            <a href="{{ route('clients.index') }}" style="background:#0d6efd;color:white;padding:8px 16px;text-decoration:none;border-radius:4px;">Veure Llistat</a>
                        @endcan
                        @if(auth()->user()->rol === 'CLIENT' && auth()->user()->client_id)
                            <a href="{{ route('clients.show', auth()->user()->client_id) }}" style="background:#0d6efd;color:white;padding:8px 16px;text-decoration:none;border-radius:4px;">El meu client</a>
                        @endif
                        @can('create', App\Models\Client::class)
                            <a href="{{ route('clients.create') }}" style="background:#198754;color:white;padding:8px 16px;text-decoration:none;border-radius:4px;">+ Nou Client</a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card h-100" style="border-left: 5px solid #198754;">
                <div class="card-body">
                    <h4>Projectes</h4>
                    <div class="d-flex gap-2 flex-wrap">
                        @can('viewAny', App\Models\Projecte::class)
                            <a href="{{ route('projectes.index') }}" style="background:#0d6efd;color:white;padding:8px 16px;text-decoration:none;border-radius:4px;">Veure Llistat</a>
                        @endcan
                        @can('create', App\Models\Projecte::class)
                            <a href="{{ route('projectes.create') }}" style="background:#198754;color:white;padding:8px 16px;text-decoration:none;border-radius:4px;">+ Nou Projecte</a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Perfil --}}
    <div style="margin-top:20px;text-align:right;">
        <a href="{{ route('profile.edit') }}" style="color:#6c757d;text-decoration:none;">
            ⚙️ Configuració del Perfil
        </a>
    </div>

</div>
</body>
</html>
