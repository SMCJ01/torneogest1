@extends('layouts.torneogest')

@section('titulo', 'Mis torneos')

@section('encabezado')
    <flux:heading size="xl" level="1">Mis torneos</flux:heading>
    <flux:text class="mb-6">Torneos que administras.</flux:text>
@endsection

@section('contenido')
    <flux:button :href="route('organizador.torneos.create')" variant="primary" class="mb-4">Crear torneo</flux:button>

    <table class="tabla">
        <thead>
            <tr>
                <th>Torneo</th>
                <th>Disciplina</th>
                <th>Formato</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Equipos</th>
                <th>Visibilidad</th>
                <th>Estado</th>
                <th>Fixture</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($torneos as $torneo)
                <tr>
                    <td>{{ $torneo->nombre }}</td>
                    <td>{{ $torneo->disciplina->nombre }}</td>
                    <td>{{ \App\Models\Torneo::FORMATOS[$torneo->formato] }}</td>
                    <td>{{ \Carbon\Carbon::parse($torneo->fecha_inicio)->format('d/m/Y') }}</td>
                    <td>{{ $torneo->fecha_fin ? \Carbon\Carbon::parse($torneo->fecha_fin)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $torneo->aprobadas }} / {{ $torneo->cupos }}</td>
                    <td>{{ ucfirst($torneo->visibilidad) }}</td>
                    <td>@include('partials.estado', ['estado' => $torneo->estado])</td>
                    <td>
                        @if ($torneo->partidos_count == 0)
                            <form action="{{ route('organizador.torneos.fixture', $torneo->id) }}" method="POST">
                                @csrf
                                <flux:button size="sm" type="submit">Generar fixture</flux:button>
                            </form>
                        @else
                            {{ $torneo->partidos_count }} partidos
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Aún no has creado torneos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
