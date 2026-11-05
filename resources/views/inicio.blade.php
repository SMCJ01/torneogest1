@extends('layouts.torneogest')

@section('titulo', 'Bienvenido')

@section('contenido')
    <section class="tg-hero rounded-3 p-4 p-md-5 my-4">
        @guest
            <h1 class="fw-bold">Organiza tus torneos sin hojas de cálculo</h1>
            <p class="lead mb-4">Crea torneos, inscribe equipos, genera el fixture y sigue la tabla de posiciones en un solo lugar.</p>
            <a href="{{ route('register') }}" class="btn btn-warning btn-lg me-2">Crear una cuenta</a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Iniciar sesión</a>
        @endguest

        @auth
            <h1 class="fw-bold">Hola, {{ auth()->user()->name }}</h1>
            <p class="lead mb-4">Ingresaste como {{ auth()->user()->rol }}. Continúa desde tu panel.</p>
            <a href="{{ route('dashboard') }}" class="btn btn-warning btn-lg">Ir a mi dashboard</a>
        @endauth
    </section>

    <h2 class="h4 mb-3">Torneos destacados</h2>
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Torneo</th>
                    <th>Disciplina</th>
                    <th>Formato</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($destacados as $torneo)
                    <tr>
                        <td>{{ $torneo['nombre'] }}</td>
                        <td>{{ $torneo['disciplina'] }}</td>
                        <td>{{ $torneo['formato'] }}</td>
                        <td>@include('partials.estado', ['estado' => $torneo['estado']])</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
