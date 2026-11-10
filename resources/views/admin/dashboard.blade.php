@extends('layouts.torneogest')

@section('titulo', 'Panel del administrador')

@section('encabezado')
    <flux:heading size="xl" level="1">Panel del administrador</flux:heading>
    <flux:text class="mb-6">Gestiona los usuarios y las disciplinas deportivas de la plataforma.</flux:text>
@endsection

@section('contenido')
    @include('partials.resumen')

    <div class="flex flex-wrap gap-2">
        <flux:button :href="route('admin.usuarios.index')" variant="primary">Ver usuarios</flux:button>
        <flux:button :href="route('admin.usuarios.create')">Registrar usuario</flux:button>
        <flux:button :href="route('admin.disciplinas.index')">Ver disciplinas</flux:button>
        <flux:button :href="route('admin.disciplinas.create')">Nueva disciplina</flux:button>
    </div>
@endsection
