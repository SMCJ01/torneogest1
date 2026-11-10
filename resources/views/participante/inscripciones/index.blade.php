@extends('layouts.torneogest')

@section('titulo', 'Mis inscripciones')

@section('encabezado')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h3">Mis inscripciones</h1>
            <p>Estado de las solicitudes de tus equipos.</p>
        </div>
        <a href="{{ route('participante.inscripciones.create') }}" class="btn btn-warning">Solicitar inscripción</a>
    </div>
@endsection

@section('contenido')
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Torneo</th>
                    <th>Equipo</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Observación</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inscripciones as $inscripcion)
                    <tr>
                        <td>{{ $inscripcion->torneo->nombre }}</td>
                        <td>{{ $inscripcion->equipo->nombre }}</td>
                        <td>{{ $inscripcion->created_at->format('d/m/Y') }}</td>
                        <td>@include('partials.estado', ['estado' => $inscripcion->estado])</td>
                        <td>{{ $inscripcion->observacion ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Todavía no tienes inscripciones.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
