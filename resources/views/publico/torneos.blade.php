@extends('layouts.torneogest')

@section('titulo', 'Torneos públicos')

@section('encabezado')
    <h1 class="h3">Torneos públicos</h1>
    <p>Consulta los torneos abiertos al público sin necesidad de registrarte.</p>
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
                    <th>Equipos</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($torneos as $torneo)
                    <tr>
                        <td>{{ $torneo['nombre'] }}</td>
                        <td>{{ $torneo['disciplina'] }}</td>
                        <td>{{ $torneo['formato'] }}</td>
                        <td>{{ $torneo['inicio'] }}</td>
                        <td>{{ $torneo['equipos'] }}</td>
                        <td>@include('partials.estado', ['estado' => $torneo['estado']])</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No hay torneos públicos por ahora.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
