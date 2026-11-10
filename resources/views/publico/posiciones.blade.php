@extends('layouts.torneogest')

@section('titulo', 'Tabla de posiciones')

@section('encabezado')
    <flux:heading size="xl" level="1">Tabla de posiciones</flux:heading>
    <flux:text class="mb-6">{{ $torneo }}</flux:text>
@endsection

@section('contenido')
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
            @foreach ($posiciones as $fila)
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
            @endforeach
        </tbody>
    </table>

    <flux:text class="mt-4">Desempate: puntos, diferencia de goles, goles a favor y enfrentamiento directo.</flux:text>
@endsection
