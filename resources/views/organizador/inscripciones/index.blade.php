@extends('layouts.torneogest')

@section('titulo', 'Solicitudes de inscripción')

@section('encabezado')
    <flux:heading size="xl" level="1">Solicitudes de inscripción</flux:heading>
    <flux:text class="mb-6">Aprueba o rechaza las solicitudes de los equipos. Si rechazas, indica el motivo.</flux:text>
@endsection

@section('contenido')
    <table class="tabla">
        <thead>
            <tr>
                <th>Torneo</th>
                <th>Equipo</th>
                <th>Capitán</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inscripciones as $inscripcion)
                <tr>
                    <td>{{ $inscripcion->torneo->nombre }}</td>
                    <td>{{ $inscripcion->equipo->nombre }}</td>
                    <td>{{ $inscripcion->equipo->capitan->name }}</td>
                    <td>{{ $inscripcion->created_at->format('d/m/Y') }}</td>
                    <td>@include('partials.estado', ['estado' => $inscripcion->estado])</td>
                    <td>
                        @if ($inscripcion->estado == 'Pendiente')
                            <form action="{{ route('organizador.inscripciones.revisar') }}" method="POST" class="flex flex-wrap gap-2">
                                @csrf
                                <input type="hidden" name="inscripcion_id" value="{{ $inscripcion->id }}">
                                <flux:input size="sm" name="motivo" placeholder="Motivo (si rechazas)" />
                                <flux:button size="sm" type="submit" name="decision" value="aprobar" variant="primary">Aprobar</flux:button>
                                <flux:button size="sm" type="submit" name="decision" value="rechazar">Rechazar</flux:button>
                            </form>
                        @else
                            {{ $inscripcion->observacion ?? 'Revisada' }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay solicitudes en tus torneos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
