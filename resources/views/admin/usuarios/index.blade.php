@extends('layouts.torneogest')

@section('titulo', 'Usuarios')

@section('encabezado')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h3">Usuarios</h1>
            <p>Usuarios registrados en la plataforma.</p>
        </div>
        <a href="{{ route('admin.usuarios.create') }}" class="btn btn-success">Registrar usuario</a>
    </div>
@endsection

@section('contenido')
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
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
    </div>
@endsection
