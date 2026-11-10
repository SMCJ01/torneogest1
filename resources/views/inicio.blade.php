@extends('layouts.torneogest')

@section('titulo', 'Inicio')

@section('contenido')
    @guest
        <h1>Bienvenido a TorneoGest</h1>
        <p>Sistema para crear torneos, inscribir equipos y ver la tabla de posiciones.</p>
        <a href="{{ route('register') }}" class="btn btn-warning">Registrarse</a>
        <a href="{{ route('login') }}" class="btn btn-primary">Iniciar sesión</a>
    @endguest

    @auth
        <h1>Hola, {{ auth()->user()->name }}</h1>
        <p>Ingresaste como {{ auth()->user()->rol }}.</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Ir a mi panel</a>
    @endauth

    <h2 class="h4 mt-5">Torneos</h2>
    <table class="table table-bordered bg-white">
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
