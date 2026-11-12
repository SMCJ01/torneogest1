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
            @foreach ($inscripciones as $inscripcion)
                <tr>
                    <td>{{ $inscripcion['torneo'] }}</td>
                    <td>{{ $inscripcion['equipo'] }}</td>
                    <td>{{ $inscripcion['capitan'] }}</td>
                    <td>{{ $inscripcion['fecha'] }}</td>
                    <td>@include('partials.estado', ['estado' => $inscripcion['estado']])</td>
                    <td>
                        @if ($inscripcion['estado'] == 'Pendiente')
                            <form action="{{ route('organizador.inscripciones.revisar') }}" method="POST" class="flex flex-wrap gap-2">
                                @csrf
                                <input type="hidden" name="inscripcion_id" value="{{ $inscripcion['id'] }}">
                                <flux:input size="sm" name="motivo" placeholder="Motivo (si rechazas)" />
                                <flux:button size="sm" type="submit" name="decision" value="aprobar" variant="primary">Aprobar</flux:button>
                                <flux:button size="sm" type="submit" name="decision" value="rechazar">Rechazar</flux:button>
                            </form>
                        @else
                            Revisada
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
