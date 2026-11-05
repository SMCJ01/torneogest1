@extends('layouts.torneogest')

@section('titulo', 'Mis torneos')

@section('encabezado')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h3">Mis torneos</h1>
            <p>Torneos que administras.</p>
        </div>
        <a href="{{ route('organizador.torneos.create') }}" class="btn btn-success">Crear torneo</a>
    </div>
@endsection

@section('contenido')
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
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
    </div>
@endsection
