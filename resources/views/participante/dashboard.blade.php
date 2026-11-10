@extends('layouts.torneogest')

@section('titulo', 'Panel del participante')

@section('encabezado')
    <flux:heading size="xl" level="1">Panel del participante</flux:heading>
    <flux:text class="mb-6">Administra tus equipos, inscríbete en torneos y revisa tu calendario.</flux:text>
@endsection

@section('contenido')
    @include('partials.resumen')

    <div class="flex flex-wrap gap-2">
        <flux:button :href="route('participante.equipos.create')" variant="primary">Crear equipo</flux:button>
        <flux:button :href="route('participante.inscripciones.create')">Solicitar inscripción</flux:button>
        <flux:button :href="route('participante.calendario.index')">Mi calendario</flux:button>
        <flux:button :href="route('participante.notificaciones.edit')">Notificaciones</flux:button>
    </div>
@endsection
