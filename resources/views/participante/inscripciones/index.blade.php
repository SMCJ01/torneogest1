@extends('layouts.torneogest')

@section('titulo', 'Mis inscripciones')

@section('encabezado')
    <flux:heading size="xl" level="1">Mis inscripciones</flux:heading>
    <flux:text class="mb-6">Estado de las solicitudes de tus equipos.</flux:text>
@endsection

@section('contenido')
    <flux:button :href="route('participante.inscripciones.create')" variant="primary" class="mb-4">Solicitar inscripción</flux:button>

    <table class="tabla">
        <thead>
            <tr>
                <th>Torneo</th>
                <th>Equipo</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Observación</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inscripciones as $inscripcion)
                <tr>
                    <td>{{ $inscripcion->torneo->nombre }}</td>
                    <td>{{ $inscripcion->equipo->nombre }}</td>
                    <td>{{ $inscripcion->created_at->format('d/m/Y') }}</td>
                    <td>@include('partials.estado', ['estado' => $inscripcion->estado])</td>
                    <td>{{ $inscripcion->observacion ?? '—' }}</td>
                    <td>
                        @if ($inscripcion->estado == 'Pendiente')
                            <form action="{{ route('participante.inscripciones.cancelar', $inscripcion->id) }}" method="POST">
                                @csrf
                                <flux:button size="sm" type="submit">Cancelar</flux:button>
                            </form>
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Todavía no tienes inscripciones.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
