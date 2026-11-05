@extends('layouts.torneogest')

@section('titulo', 'Partidos')

@section('encabezado')
    <h1 class="h3">Fixture · Copa UDH 2026</h1>
    <p>Partidos programados y resultados registrados.</p>
@endsection

@section('contenido')
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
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
                        <td class="fw-bold">{{ $partido['marcador'] }}</td>
                        <td>@include('partials.estado', ['estado' => $partido['estado']])</td>
                        <td>
                            @if ($partido['estado'] !== 'Finalizado')
                                <a href="{{ route('organizador.partidos.resultado', $partido['id']) }}" class="btn btn-warning btn-sm">Registrar resultado</a>
                            @else
                                <span class="text-secondary small">Cerrado</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
