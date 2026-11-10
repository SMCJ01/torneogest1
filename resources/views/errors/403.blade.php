@extends('layouts.torneogest')

@section('titulo', 'Acceso denegado')

@section('contenido')
    <div class="py-10 text-center">
        <flux:heading size="xl" level="1">403 - Acceso denegado</flux:heading>
        <flux:text class="mb-6">{{ $exception->getMessage() ?: 'No tienes permiso para acceder a esta sección.' }}</flux:text>
        <flux:button :href="auth()->check() ? route('dashboard') : route('home')" variant="primary">Volver a mi inicio</flux:button>
    </div>
@endsection
