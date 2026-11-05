@extends('layouts.torneogest')

@section('titulo', 'Acceso denegado')

@section('contenido')
    <div class="text-center py-5">
        <h1 class="display-4">403</h1>
        <p class="lead">{{ $exception->getMessage() ?: 'No tienes permiso para acceder a esta sección.' }}</p>
        <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="btn btn-primary">Volver a mi inicio</a>
    </div>
@endsection
