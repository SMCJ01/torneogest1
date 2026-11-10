@if ($estado == 'Aprobada' || $estado == 'Finalizado' || $estado == 'Activo' || $estado == 'Sí')
    <span class="badge bg-success">{{ $estado }}</span>
@elseif ($estado == 'Pendiente' || $estado == 'Inscripciones' || $estado == 'Programado')
    <span class="badge bg-warning text-dark">{{ $estado }}</span>
@elseif ($estado == 'En curso')
    <span class="badge bg-primary">{{ $estado }}</span>
@else
    <span class="badge bg-secondary">{{ $estado }}</span>
@endif
