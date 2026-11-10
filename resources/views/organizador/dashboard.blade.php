@extends('layouts.torneogest')

@section('titulo', 'Panel del organizador')

@section('encabezado')
    <flux:heading size="xl" level="1">Panel del organizador</flux:heading>
    <flux:text class="mb-6">Crea torneos, revisa inscripciones y registra los resultados de tus partidos.</flux:text>
@endsection

@section('contenido')
    @include('partials.resumen')

    <div class="flex flex-wrap gap-2">
        <flux:button :href="route('organizador.torneos.create')" variant="primary">Crear torneo</flux:button>
        <flux:button :href="route('organizador.torneos.index')">Mis torneos</flux:button>
        <flux:button :href="route('organizador.inscripciones.index')">Revisar inscripciones</flux:button>
        <flux:button :href="route('organizador.partidos.index')">Partidos y resultados</flux:button>
    </div>
@endsection
