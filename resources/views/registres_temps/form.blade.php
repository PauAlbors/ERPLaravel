<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar registre de temps</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container" style="max-width: 720px;">
    <h1 class="mb-4">Editar registre de temps</h1>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('projectes.tickets.registres-temps.update', [$projecte, $ticket, $registresTemp]) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="data" class="form-label"><strong>Data</strong></label>
                    <input
                        id="data"
                        name="data"
                        type="date"
                        class="form-control @error('data') is-invalid @enderror"
                        value="{{ old('data', optional($registresTemp->data)->format('Y-m-d')) }}"
                        max="{{ now()->toDateString() }}"
                        required
                    >
                    @error('data')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="hores_treballades" class="form-label"><strong>Hores</strong></label>
                    <input
                        id="hores_treballades"
                        name="hores_treballades"
                        type="number"
                        step="0.25"
                        min="0.25"
                        class="form-control @error('hores_treballades') is-invalid @enderror"
                        value="{{ old('hores_treballades', $registresTemp->hores_treballades) }}"
                        required
                    >
                    @error('hores_treballades')
                        <div class="invalid-feedback">{{ $message }}</div>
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
                    >{{ old('descripcio_treball', $registresTemp->descripcio_treball) }}</textarea>
                    @error('descripcio_treball')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar canvis</button>
                    <a href="{{ route('projectes.tickets.show', [$projecte, $ticket]) }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>

