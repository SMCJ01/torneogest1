@extends('layouts.torneogest')

@section('titulo', 'Mis equipos')

@section('encabezado')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h3">Mis equipos</h1>
            <p>Equipos de los que eres capitán o integrante.</p>
        </div>
        <a href="{{ route('participante.equipos.create') }}" class="btn btn-success">Crear equipo</a>
    </div>
@endsection

@section('contenido')
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Equipo</th>
                    <th>Disciplina</th>
                    <th>Capitán</th>
                    <th>Integrantes</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($equipos as $equipo)
                    <tr>
                        <td>{{ $equipo['nombre'] }}</td>
                        <td>{{ $equipo['disciplina'] }}</td>
                        <td>{{ $equipo['capitan'] }}</td>
                        <td>{{ $equipo['integrantes'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Todavía no perteneces a ningún equipo.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
