@php
    $colors = [
        'PLANIFICACIO' => 'warning',
        'EN_CURS' => 'primary',
        'PAUSAT' => 'secondary',
        'FINALIZAT' => 'success',
        'CANCELAT' => 'danger'
    ];
@endphp
<span class="badge bg-{{ $colors[$estado] ?? 'secondary' }}">{{ ucfirst(str_replace('_', ' ', $estado)) }}</span>
