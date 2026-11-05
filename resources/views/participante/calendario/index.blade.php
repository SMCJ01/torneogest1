@extends('layouts.torneogest')

@section('titulo', 'Mi calendario')

@section('encabezado')
    <h1 class="h3">Mi calendario</h1>
    <p>Próximos partidos de tus equipos.</p>
@endsection

@section('contenido')
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Fecha y hora</th>
                    <th>Torneo</th>
                    <th>Mi equipo</th>
                    <th>Rival</th>
                    <th>Sede</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($partidos as $partido)
                    <tr>
                        <td>{{ $partido['fecha'] }}</td>
                        <td>{{ $partido['torneo'] }}</td>
                        <td>{{ $partido['equipo'] }}</td>
                        <td>{{ $partido['rival'] }}</td>
                        <td>{{ $partido['sede'] }}</td>
                        <td>@include('partials.estado', ['estado' => $partido['estado']])</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No tienes partidos programados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
