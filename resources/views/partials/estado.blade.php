@php
    $clase = match ($estado) {
        'Finalizado', 'Aprobada', 'Activo', 'Sí' => 'tg-estado-ok',
        'Pendiente', 'Inscripciones', 'Programado' => 'tg-estado-pendiente',
        'En curso' => 'tg-estado-info',
        default => 'tg-estado-neutro',
    };
@endphp
<span class="tg-estado {{ $clase }}">{{ $estado }}</span>
