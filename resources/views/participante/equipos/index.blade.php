@extends('layouts.torneogest')

@section('titulo', 'Mis equipos')

@section('encabezado')
    <flux:heading size="xl" level="1">Mis equipos</flux:heading>
    <flux:text class="mb-6">Equipos de los que eres capitán.</flux:text>
@endsection

@section('contenido')
    <flux:button :href="route('participante.equipos.create')" variant="primary" class="mb-4">Crear equipo</flux:button>

    <table class="tabla">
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
                    <td>{{ $equipo->nombre }}</td>
                    <td>{{ $equipo->disciplina->nombre }}</td>
                    <td>{{ $equipo->capitan->name }}</td>
                    <td>{{ $equipo->integrantes }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Todavía no tienes equipos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
