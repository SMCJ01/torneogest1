@extends('layouts.torneogest')

@section('titulo', 'Tabla de posiciones')

@section('encabezado')
    <flux:heading size="xl" level="1">Tabla de posiciones</flux:heading>
    <flux:text class="mb-6">Se calcula con los resultados de los partidos finalizados.</flux:text>
@endsection

@section('contenido')
    @if ($torneo)
        <form action="{{ route('publico.posiciones') }}" method="GET" class="mb-4 flex max-w-lg items-end gap-2">
            <flux:select name="torneo" label="Torneo">
                @foreach ($torneos as $opcion)
                    <flux:select.option value="{{ $opcion->id }}" :selected="$opcion->id == $torneo->id">{{ $opcion->nombre }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:button type="submit">Ver</flux:button>
        </form>

        <table class="tabla">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Equipo</th>
                    <th>PJ</th>
                    <th>PG</th>
                    <th>PE</th>
                    <th>PP</th>
                    <th>GF</th>
                    <th>GC</th>
                    <th>DG</th>
                    <th>Pts</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posiciones as $fila)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $fila['equipo'] }}</td>
                        <td>{{ $fila['pj'] }}</td>
                        <td>{{ $fila['pg'] }}</td>
                        <td>{{ $fila['pe'] }}</td>
                        <td>{{ $fila['pp'] }}</td>
                        <td>{{ $fila['gf'] }}</td>
                        <td>{{ $fila['gc'] }}</td>
                        <td>{{ $fila['gf'] - $fila['gc'] }}</td>
                        <td><b>{{ $fila['pts'] }}</b></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10">Este torneo no tiene equipos aprobados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <flux:text class="mt-4">Orden: puntos, diferencia de goles y goles a favor. Puntos por victoria: {{ $torneo->disciplina->puntos_victoria }}; por empate: {{ $torneo->disciplina->puntos_empate }}.</flux:text>
    @else
        <flux:text>Todavía no hay torneos públicos con partidos.</flux:text>
    @endif
@endsection
