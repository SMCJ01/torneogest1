@extends('layouts.torneogest')

@section('titulo', 'Dashboard administrador')

@section('encabezado')
    <h1 class="h3">Panel del administrador</h1>
    <p>Gestiona los usuarios y las disciplinas deportivas de la plataforma.</p>
@endsection

@section('contenido')
    @include('partials.resumen')

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-primary">Ver usuarios</a>
        <a href="{{ route('admin.usuarios.create') }}" class="btn btn-success">Registrar usuario</a>
        <a href="{{ route('admin.disciplinas.index') }}" class="btn btn-outline-primary">Ver disciplinas</a>
        <a href="{{ route('admin.disciplinas.create') }}" class="btn btn-warning">Nueva disciplina</a>
    </div>
@endsection
