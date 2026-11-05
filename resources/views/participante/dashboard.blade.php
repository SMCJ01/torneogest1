@extends('layouts.torneogest')

@section('titulo', 'Dashboard participante')

@section('encabezado')
    <h1 class="h3">Panel del participante</h1>
    <p>Administra tus equipos, inscríbete en torneos y revisa tu calendario.</p>
@endsection

@section('contenido')
    @include('partials.resumen')

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('participante.equipos.create') }}" class="btn btn-success">Crear equipo</a>
        <a href="{{ route('participante.inscripciones.create') }}" class="btn btn-warning">Solicitar inscripción</a>
        <a href="{{ route('participante.calendario.index') }}" class="btn btn-primary">Mi calendario</a>
        <a href="{{ route('participante.notificaciones.edit') }}" class="btn btn-outline-primary">Notificaciones</a>
    </div>
@endsection
