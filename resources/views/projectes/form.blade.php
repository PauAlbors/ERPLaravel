<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($projecte->id) ? 'Editar' : 'Crear' }} Projecte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h1>{{ isset($projecte->id) ? 'Editar: '.$projecte->codi_projecte : 'Afegir Projecte' }}</h1>

    @if (session('success'))
        <div style="color: green; background: #efe; padding: 10px; border-radius: 5px; margin: 20px 0;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="color:red;background:#fee;padding:10px;border-radius:5px;margin:20px 0;">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($projecte->id) ? route('projectes.update', $projecte) : route('projectes.store') }}" method="POST">
        @csrf
        @if(isset($projecte->id)) @method('PUT') @endif
        @if(!isset($projecte->id))
            <input type="hidden" name="gestor_id" value="{{ auth()->id() }}">
        @endif

        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Client:</label>
            @if(!isset($projecte->id))
                <select name="client_id" required style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
                    <option value="">Selecciona client</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->nom }} ({{ $client->cif }})
                        </option>
                    @endforeach
                </select>
                @error('client_id')
                    <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
                @enderror
            @else
                <input type="text" value="{{ $projecte->client->nom ?? '-' }}" readonly
                       style="width:100%;padding:8px;background:#f8f9fa;border:1px solid #ddd;border-radius:4px;">
            @endif
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Gestor:</label>
            @if(!isset($projecte->id))
                <input type="text" value="{{ $gestor->name }}" readonly
                       style="width:100%;padding:8px;background:#f8f9fa;border:1px solid #ddd;border-radius:4px;">
            @else
                <select name="gestor_id" required style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
                    @foreach($gestors as $gestorItem)
                        <option value="{{ $gestorItem->id }}" {{ (string) old('gestor_id', $projecte->gestor_id) === (string) $gestorItem->id ? 'selected' : '' }}>
                            {{ $gestorItem->name }}
                        </option>
                    @endforeach
                </select>
                @error('gestor_id')
                    <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
                @enderror
            @endif
        </div>

        @if(isset($projecte->id))
        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Codi Projecte:</label>
            <input type="text" value="{{ $projecte->codi_projecte }}" readonly
                   style="width:100%;padding:8px;background:#f8f9fa;border:1px solid #ddd;border-radius:4px;">
        </div>
        @endif

        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Nom:</label>
            <input type="text" name="nom" value="{{ old('nom', $projecte->nom ?? '') }}" required
                   style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
            @error('nom')
                <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Descripció:</label>
            <textarea name="descripcio" rows="3" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">{{ old('descripcio', $projecte->descripcio ?? '') }}</textarea>
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Estat:</label>
            <select name="estat" required style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
                @foreach(['PLANIFICACIO', 'EN_CURS', 'PAUSAT', 'FINALIZAT', 'CANCELAT'] as $e)
                    <option value="{{ $e }}" {{ old('estat', $projecte->estat ?? 'PLANIFICACIO') == $e ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $e)) }}
                    </option>
                @endforeach
            </select>
            @error('estat')
                <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Data inici:</label>
            <input type="date" name="data_inici"
                   value="{{ old('data_inici', isset($projecte->data_inici) ? $projecte->data_inici->format('Y-m-d') : '') }}"
                   style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Data fi prevista:</label>
            <input type="date" name="data_fi_prevista"
                   value="{{ old('data_fi_prevista', isset($projecte->data_fi_prevista) ? $projecte->data_fi_prevista->format('Y-m-d') : '') }}"
                   style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
        </div>

        @if(isset($projecte->id))
            <div style="margin-bottom:15px;">
                <label style="display:block;font-weight:bold;margin-bottom:5px;">Data fi real:</label>
                <input type="date" name="data_fi_real"
                       value="{{ old('data_fi_real', isset($projecte->data_fi_real) ? $projecte->data_fi_real->format('Y-m-d') : '') }}"
                       style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
            </div>
        @endif

        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Hores estimades:</label>
            <input type="number" name="pressupost_hores_estimades" min="1" required
                   value="{{ old('pressupost_hores_estimades', $projecte->pressupost_hores_estimades ?? '') }}"
                   style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
            @error('pressupost_hores_estimades')
                <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
            @enderror
        </div>

        @if(isset($projecte->id))
            <div style="margin-bottom:15px;">
                <label style="display:block;font-weight:bold;margin-bottom:5px;">Hores reals:</label>
                <input type="number" name="pressupost_hores_reals" min="0" step="0.01"
                       value="{{ old('pressupost_hores_reals', $projecte->pressupost_hores_reals ?? 0) }}"
                       style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
            </div>
        @endif

        <div>
            <button type="submit" style="background:#28a745;color:white;padding:10px 20px;border:none;border-radius:4px;font-size:16px;cursor:pointer;">
                Guardar
            </button>
            <a href="{{ route('projectes.index') }}" style="background:#6c757d;color:white;padding:10px 20px;text-decoration:none;border-radius:4px;margin-left:10px;display:inline-block;">
                Cancel·lar
            </a>
        </div>
    </form>

    <div style="margin-top:30px;">
        <a href="{{ route('projectes.index') }}" style="color:#007bff;">← Tornar al llistat</a>
    </div>
</div>
</body>
</html>
