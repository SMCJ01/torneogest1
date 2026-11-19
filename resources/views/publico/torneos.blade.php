@extends('layouts.torneogest')

@section('titulo', 'Torneos públicos')

@section('encabezado')
    <flux:heading size="xl" level="1">Torneos públicos</flux:heading>
    <flux:text class="mb-6">Consulta los torneos abiertos al público sin necesidad de registrarte.</flux:text>
@endsection

@section('contenido')
    <table class="tabla">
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
                    <td>{{ $torneo->nombre }}</td>
                    <td>{{ $torneo->disciplina->nombre }}</td>
                    <td>{{ \App\Models\Torneo::FORMATOS[$torneo->formato] }}</td>
                    <td>{{ \Carbon\Carbon::parse($torneo->fecha_inicio)->format('d/m/Y') }}</td>
                    <td>{{ $torneo->aprobadas }} / {{ $torneo->cupos }}</td>
                    <td>@include('partials.estado', ['estado' => $torneo->estado])</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay torneos públicos por ahora.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
