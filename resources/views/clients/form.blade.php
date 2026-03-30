<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($client->id) ? 'Editar Client' : 'Crear Client' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h1>{{ isset($client->id) ? 'Editar Client' : 'Afegir Client' }}</h1>

    @if ($errors->any())
        <div style="color: red; background: #fee; padding: 10px; border-radius: 5px; margin: 20px 0;">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div style="color: green; background: #efe; padding: 10px; border-radius: 5px; margin: 20px 0;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ isset($client->id) ? route('clients.update', $client) : route('clients.store') }}" method="POST">
        @csrf
        @if(isset($client->id))
            @method('PUT')
        @endif

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Nom:</label>
            <input type="text" name="nom" value="{{ old('nom', $client->nom ?? '') }}"
                   required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            @error('nom')
                <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">CIF/NIF:</label>
            <input type="text" name="cif" value="{{ old('cif', $client->cif ?? '') }}"
                   required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            @error('cif')
                <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Email contacte:</label>
            <input type="email" name="email_contacte" value="{{ old('email_contacte', $client->email_contacte ?? '') }}"
                   required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            @error('email_contacte')
                <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Telèfon:</label>
            <input type="text" name="telefon" value="{{ old('telefon', $client->telefon ?? '') }}"
                   style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            @error('telefon')
                <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Direcció:</label>
            <textarea name="direccio" rows="3" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            {{ old('direccio', $client->direccio ?? '') }}</textarea>
            @error('direccio')
                <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
            @enderror
        </div>

        @if(isset($client))
            <div style="margin-bottom: 15px;">
                <label style="display: block; font-weight: bold; margin-bottom: 5px;">Actiu:</label>
                <select name="actiu" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="1" {{ old('actiu', $client->actiu) ? 'selected' : '' }}>Actiu</option>
                    <option value="0" {{ !old('actiu', $client->actiu) ? 'selected' : '' }}>Inactiu</option>
                </select>
                @error('actiu')
                    <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
                @enderror
            </div>
        @endif

        <div>
            <button type="submit" style="background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">
                Guardar
            </button>
            <a href="{{ route('clients.index') }}" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; margin-left: 10px; display: inline-block;">
                Cancel·lar
            </a>
        </div>
    </form>

    <div style="margin-top: 30px;">
        <a href="{{ route('clients.index') }}" style="color: #007bff; text-decoration: none;">
            ← Tornar a llistat
        </a>
    </div>
</div>
</body>
</html>
