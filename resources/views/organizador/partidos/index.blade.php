@extends('layouts.torneogest')

@section('titulo', 'Partidos')

@section('encabezado')
    <flux:heading size="xl" level="1">Partidos</flux:heading>
    <flux:text class="mb-6">Partidos de tus torneos y resultados registrados.</flux:text>
@endsection

@section('contenido')
    <form action="{{ route('organizador.partidos.recordatorios') }}" method="POST" class="mb-4">
        @csrf
        <flux:button type="submit" variant="primary">Enviar recordatorios por correo</flux:button>
    </form>

    <table class="tabla">
        <thead>
            <tr>
                <th>Torneo</th>
                <th>Fecha N.º</th>
                <th>Local</th>
                <th>Visitante</th>
                <th>Fecha y hora</th>
                <th>Sede</th>
                <th>Marcador</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($partidos as $partido)
                <tr>
                    <td>{{ $partido->torneo->nombre }}</td>
                    <td>{{ $partido->ronda }}</td>
                    <td>{{ $partido->local->nombre }}</td>
                    <td>{{ $partido->visitante->nombre }}</td>
                    <td>{{ \Carbon\Carbon::parse($partido->fecha)->format('d/m/Y H:i') }}</td>
                    <td>{{ $partido->sede }}</td>
                    <td>{{ $partido->estado == 'Finalizado' ? $partido->goles_local . ' - ' . $partido->goles_visitante : '-' }}</td>
                    <td>@include('partials.estado', ['estado' => $partido->estado])</td>
                    <td>
                        @if ($partido->estado != 'Finalizado')
                            <flux:button size="sm" :href="route('organizador.partidos.resultado', $partido->id)">Registrar resultado</flux:button>
                        @else
                            Cerrado
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">No hay partidos en tus torneos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
