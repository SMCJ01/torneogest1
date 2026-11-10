@extends('layouts.torneogest')

@section('titulo', 'Inicio')

@section('contenido')
    @guest
        <flux:heading size="xl" level="1">Bienvenido a TorneoGest</flux:heading>
        <flux:text class="mb-4">Sistema para crear torneos, inscribir equipos y ver la tabla de posiciones.</flux:text>
        <div class="flex gap-2">
            <flux:button :href="route('register')" variant="primary">Registrarse</flux:button>
            <flux:button :href="route('login')">Iniciar sesión</flux:button>
        </div>
    @endguest

    @auth
        <flux:heading size="xl" level="1">Hola, {{ auth()->user()->name }}</flux:heading>
        <flux:text class="mb-4">Ingresaste como {{ auth()->user()->rol }}.</flux:text>
        <flux:button :href="route('dashboard')" variant="primary">Ir a mi panel</flux:button>
    @endauth

    <flux:heading size="lg" class="mt-8 mb-4">Torneos</flux:heading>
    <table class="tabla">
        <thead>
            <tr>
                <th>Torneo</th>
                <th>Disciplina</th>
                <th>Fecha de inicio</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($torneos as $torneo)
                <tr>
                    <td>{{ $torneo->nombre }}</td>
                    <td>{{ $torneo->disciplina->nombre }}</td>
                    <td>{{ \Carbon\Carbon::parse($torneo->fecha_inicio)->format('d/m/Y') }}</td>
                    <td>@include('partials.estado', ['estado' => $torneo->estado])</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No hay torneos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
