@extends('layouts.torneogest')

@section('titulo', 'Inscripciones')

@section('encabezado')
    <h1 class="h3">Solicitudes de inscripción</h1>
    <p>Aprueba o rechaza las solicitudes de los equipos. Si rechazas, indica el motivo.</p>
@endsection

@section('contenido')
    @error('motivo')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Torneo</th>
                    <th>Equipo</th>
                    <th>Capitán</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inscripciones as $inscripcion)
                    <tr>
                        <td>{{ $inscripcion['torneo'] }}</td>
                        <td>{{ $inscripcion['equipo'] }}</td>
                        <td>{{ $inscripcion['capitan'] }}</td>
                        <td>{{ $inscripcion['fecha'] }}</td>
                        <td>@include('partials.estado', ['estado' => $inscripcion['estado']])</td>
                        <td>
                            @if ($inscripcion['estado'] === 'Pendiente')
                                <form action="{{ route('organizador.inscripciones.revisar') }}" method="POST" class="d-flex flex-wrap gap-1">
                                    @csrf
                                    <input type="hidden" name="inscripcion_id" value="{{ $inscripcion['id'] }}">
                                    <input type="text" name="motivo" class="form-control form-control-sm" placeholder="Motivo (si rechazas)">
                                    <button type="submit" name="decision" value="aprobar" class="btn btn-success btn-sm">Aprobar</button>
                                    <button type="submit" name="decision" value="rechazar" class="btn btn-outline-primary btn-sm">Rechazar</button>
                                </form>
                            @else
                                <span class="text-secondary small">Revisada</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
