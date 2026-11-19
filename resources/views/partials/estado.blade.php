@if ($estado == 'Aprobada' || $estado == 'Finalizado' || $estado == 'Activo' || $estado == 'Sí')
    <flux:badge size="sm" color="green">{{ $estado }}</flux:badge>
@elseif ($estado == 'Pendiente' || $estado == 'Inscripciones' || $estado == 'Programado')
    <flux:badge size="sm" color="amber">{{ $estado }}</flux:badge>
@elseif ($estado == 'En curso')
    <flux:badge size="sm" color="blue">{{ $estado }}</flux:badge>
@elseif ($estado == 'Rechazada')
    <flux:badge size="sm" color="red">{{ $estado }}</flux:badge>
@else
    <flux:badge size="sm">{{ $estado }}</flux:badge>
@endif
