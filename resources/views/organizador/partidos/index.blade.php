@extends('layouts.torneogest')

@section('titulo', 'Fixture - Copa UDH 2026')

@section('encabezado')
    <flux:heading size="xl" level="1">Fixture - Copa UDH 2026</flux:heading>
    <flux:text class="mb-6">Partidos programados y resultados registrados.</flux:text>
@endsection

@section('contenido')
    <table class="tabla">
        <thead>
            <tr>
                <th>Ronda</th>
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
            @foreach ($partidos as $partido)
                <tr>
                    <td>{{ $partido['ronda'] }}</td>
                    <td>{{ $partido['local'] }}</td>
                    <td>{{ $partido['visitante'] }}</td>
                    <td>{{ $partido['fecha'] }}</td>
                    <td>{{ $partido['sede'] }}</td>
                    <td>{{ $partido['marcador'] }}</td>
                    <td>@include('partials.estado', ['estado' => $partido['estado']])</td>
                    <td>
                        @if ($partido['estado'] != 'Finalizado')
                            <flux:button size="sm" :href="route('organizador.partidos.resultado', $partido['id'])">Registrar resultado</flux:button>
                        @else
                            Cerrado
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
