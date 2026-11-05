@extends('layouts.torneogest')

@section('titulo', 'Disciplinas')

@section('encabezado')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h3">Disciplinas deportivas</h1>
            <p>Deportes y juegos con sus reglas de puntuación.</p>
        </div>
        <a href="{{ route('admin.disciplinas.create') }}" class="btn btn-success">Nueva disciplina</a>
    </div>
@endsection

@section('contenido')
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Disciplina</th>
                    <th>Modalidad</th>
                    <th>Pts. victoria</th>
                    <th>Pts. empate</th>
                    <th>Permite empate</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($disciplinas as $disciplina)
                    <tr>
                        <td>{{ $disciplina['id'] }}</td>
                        <td>{{ $disciplina['nombre'] }}</td>
                        <td>{{ $disciplina['modalidad'] }}</td>
                        <td>{{ $disciplina['victoria'] }}</td>
                        <td>{{ $disciplina['empate'] }}</td>
                        <td>@include('partials.estado', ['estado' => $disciplina['permite_empate'] ? 'Sí' : 'No'])</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
