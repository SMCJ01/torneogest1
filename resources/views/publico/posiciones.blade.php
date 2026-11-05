@extends('layouts.torneogest')

@section('titulo', 'Tabla de posiciones')

@section('encabezado')
    <h1 class="h3">Tabla de posiciones</h1>
    <p>{{ $torneo }}</p>
@endsection

@section('contenido')
    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead>
                <tr>
                    <th>#</th>
                    <th class="text-start">Equipo</th>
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
                        <td class="text-start">{{ $fila['equipo'] }}</td>
                        <td>{{ $fila['pj'] }}</td>
                        <td>{{ $fila['pg'] }}</td>
                        <td>{{ $fila['pe'] }}</td>
                        <td>{{ $fila['pp'] }}</td>
                        <td>{{ $fila['gf'] }}</td>
                        <td>{{ $fila['gc'] }}</td>
                        <td>{{ $fila['gf'] - $fila['gc'] }}</td>
                        <td class="fw-bold">{{ $fila['pts'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="small text-secondary">Desempate: puntos, diferencia de goles, goles a favor y enfrentamiento directo.</p>
@endsection
