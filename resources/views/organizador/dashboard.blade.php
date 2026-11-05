@extends('layouts.torneogest')

@section('titulo', 'Dashboard organizador')

@section('encabezado')
    <h1 class="h3">Panel del organizador</h1>
    <p>Crea torneos, revisa inscripciones y registra los resultados de tus partidos.</p>
@endsection

@section('contenido')
    @include('partials.resumen')

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('organizador.torneos.create') }}" class="btn btn-success">Crear torneo</a>
        <a href="{{ route('organizador.torneos.index') }}" class="btn btn-primary">Mis torneos</a>
        <a href="{{ route('organizador.inscripciones.index') }}" class="btn btn-warning">Revisar inscripciones</a>
        <a href="{{ route('organizador.partidos.index') }}" class="btn btn-outline-primary">Partidos y resultados</a>
    </div>
@endsection
