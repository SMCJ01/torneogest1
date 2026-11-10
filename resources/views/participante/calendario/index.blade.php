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
                        <td>{{ \Carbon\Carbon::parse($partido->fecha)->format('d/m/Y H:i') }}</td>
                        <td>{{ $partido->torneo->nombre }}</td>
                        @if ($idsEquipos->contains($partido->equipo_local_id))
                            <td>{{ $partido->local->nombre }}</td>
                            <td>{{ $partido->visitante->nombre }}</td>
                        @else
                            <td>{{ $partido->visitante->nombre }}</td>
                            <td>{{ $partido->local->nombre }}</td>
                        @endif
                        <td>{{ $partido->sede }}</td>
                        <td>@include('partials.estado', ['estado' => $partido->estado])</td>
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
