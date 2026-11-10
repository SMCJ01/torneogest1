@extends('layouts.torneogest')

@section('titulo', 'Mis torneos')

@section('encabezado')
    <flux:heading size="xl" level="1">Mis torneos</flux:heading>
    <flux:text class="mb-6">Torneos que administras.</flux:text>
@endsection

@section('contenido')
    <flux:button :href="route('organizador.torneos.create')" variant="primary" class="mb-4">Crear torneo</flux:button>

    <table class="tabla">
        <thead>
            <tr>
                <th>Torneo</th>
                <th>Disciplina</th>
                <th>Formato</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Equipos</th>
                <th>Visibilidad</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($torneos as $torneo)
                <tr>
                    <td>{{ $torneo['nombre'] }}</td>
                    <td>{{ $torneo['disciplina'] }}</td>
                    <td>{{ $torneo['formato'] }}</td>
                    <td>{{ $torneo['inicio'] }}</td>
                    <td>{{ $torneo['fin'] }}</td>
                    <td>{{ $torneo['equipos'] }}</td>
                    <td>{{ $torneo['visibilidad'] }}</td>
                    <td>@include('partials.estado', ['estado' => $torneo['estado']])</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
