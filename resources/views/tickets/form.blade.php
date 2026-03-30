<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($ticket->id) ? 'Editar Ticket' : 'Crear Ticket' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    @php
        $isEdit = isset($ticket) && isset($ticket->id);
        $creadorNom = $isEdit
            ? ($user->name ?? ('Usuari #' . ($ticket->creador_id ?? '-')))
            : ($user->name ?? (auth()->user()->name ?? '-'));
        $creadorId = $isEdit ? ($ticket->creador_id ?? null) : ($user->id ?? auth()->id());
    @endphp
    <h1>{{ $isEdit ? 'Editar: '.$ticket->codi_ticket : 'Crear Ticket per al projecte '.$projecte->codi_projecte }}</h1>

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

    <form action="{{ $isEdit ? route('projectes.tickets.update', [$projecte, $ticket]) : route('projectes.tickets.store', $projecte) }}" method="POST">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <input type="hidden" name="projecte_id" value="{{ $projecte->id }}">
        <input type="hidden" name="creador_id" value="{{ $creadorId }}">
        @if(!$isEdit && isset($ticketPare) && $ticketPare)
            <input type="hidden" name="ticket_pare_id" value="{{ $ticketPare->id }}">
        @endif
        @if($isEdit)
            <input type="hidden" name="codi_ticket" value="{{ $ticket->codi_ticket }}">
        @endif

        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Projecte:</label>
            <input type="text" value="{{ $projecte->codi_projecte }}" readonly
                   style="width:100%;padding:8px;background:#f8f9fa;border:1px solid #ddd;border-radius:4px;">
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Creador:</label>
            <input type="text" value="{{ $creadorNom }}" readonly
                   style="width:100%;padding:8px;background:#f8f9fa;border:1px solid #ddd;border-radius:4px;">
        </div>

        @if(!$isEdit && isset($ticketPare) && $ticketPare)
            <div style="margin-bottom:15px;">
                <label style="display:block;font-weight:bold;margin-bottom:5px;">Ticket pare:</label>
                <input type="text" value="{{ $ticketPare->codi_ticket }} - {{ $ticketPare->titol }}" readonly
                       style="width:100%;padding:8px;background:#f8f9fa;border:1px solid #ddd;border-radius:4px;">
            </div>
        @endif

        @if($isEdit)
            <div style="margin-bottom:15px;">
                <label style="display:block;font-weight:bold;margin-bottom:5px;">Codi Ticket:</label>
                <input type="text" value="{{ $ticket->codi_ticket }}" readonly
                       style="width:100%;padding:8px;background:#f8f9fa;border:1px solid #ddd;border-radius:4px;">
            </div>
        @endif

        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Titol:</label>
            <input type="text" name="titol" required
                   value="{{ old('titol', $ticket->titol ?? '') }}"
                   style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">
            @error('titol')
                <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Descripcio:</label>
            <textarea name="descripcio" rows="4"
                      style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;">{{ old('descripcio', $ticket->descripcio ?? '') }}</textarea>
            @error('descripcio')
                <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block;font-weight:bold;margin-bottom:5px;">Estat:</label>
            @if($isEdit)
                <input type="hidden" name="estat" value="{{ $ticket->estat }}">
                <input type="text" value="{{ $ticket->estat }}" readonly
                       style="width:100%;padding:8px;background:#f8f9fa;border:1px solid #ddd;border-radius:4px;">
                <small style="color:#6c757d;">Canvia l'estat des del detall del ticket.</small>
            @else
                <input type="hidden" name="estat" value="NOU">
                <input type="text" value="NOU" readonly
                       style="width:100%;padding:8px;background:#f8f9fa;border:1px solid #ddd;border-radius:4px;">
            @endif
            @error('estat')
                <div style="color:red;font-size:14px;margin-top:5px;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <button type="submit" style="background:#28a745;color:white;padding:10px 20px;border:none;border-radius:4px;font-size:16px;cursor:pointer;">
                Guardar
            </button>
            <a href="{{ route('projectes.tickets.index', $projecte) }}" style="background:#6c757d;color:white;padding:10px 20px;text-decoration:none;border-radius:4px;margin-left:10px;display:inline-block;">
                Cancel-lar
            </a>
        </div>
    </form>

    <div style="margin-top:30px;">
        <a href="{{ route('projectes.tickets.index', $projecte) }}" style="color:#007bff;"><- Tornar al llistat de tickets</a>
    </div>
</div>
</body>
</html>

