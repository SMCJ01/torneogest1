@extends('layouts.torneogest')

@section('titulo', 'Usuarios')

@section('encabezado')
    <flux:heading size="xl" level="1">Usuarios</flux:heading>
    <flux:text class="mb-6">Usuarios registrados en la plataforma.</flux:text>
@endsection

@section('contenido')
    <flux:button :href="route('admin.usuarios.create')" variant="primary" class="mb-4">Registrar usuario</flux:button>

    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Rol</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario['id'] }}</td>
                    <td>{{ $usuario['nombre'] }}</td>
                    <td>{{ $usuario['email'] }}</td>
                    <td>{{ $usuario['telefono'] }}</td>
                    <td>{{ ucfirst($usuario['rol']) }}</td>
                    <td>@include('partials.estado', ['estado' => $usuario['activo'] ? 'Activo' : 'Inactivo'])</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
