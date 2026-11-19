@extends('layouts.torneogest')

@section('titulo', 'Disciplinas deportivas')

@section('encabezado')
    <flux:heading size="xl" level="1">Disciplinas deportivas</flux:heading>
    <flux:text class="mb-6">Deportes y juegos con sus reglas de puntuación.</flux:text>
@endsection

@section('contenido')
    <flux:button :href="route('admin.disciplinas.create')" variant="primary" class="mb-4">Nueva disciplina</flux:button>

    <table class="tabla">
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
                    <td>{{ $disciplina->id }}</td>
                    <td>{{ $disciplina->nombre }}</td>
                    <td>{{ ucfirst($disciplina->modalidad) }}</td>
                    <td>{{ $disciplina->puntos_victoria }}</td>
                    <td>{{ $disciplina->puntos_empate }}</td>
                    <td>{{ $disciplina->permite_empate ? 'Sí' : 'No' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
