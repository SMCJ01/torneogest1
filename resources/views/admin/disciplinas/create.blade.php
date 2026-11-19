@extends('layouts.torneogest')

@section('titulo', 'Nueva disciplina')

@section('encabezado')
    <flux:heading size="xl" level="1">Nueva disciplina</flux:heading>
    <flux:text class="mb-6">Define el deporte o juego y sus reglas de puntuación.</flux:text>
@endsection

@section('contenido')
    <form action="{{ route('admin.disciplinas.store') }}" method="POST" class="max-w-lg space-y-6" novalidate>
        @csrf

        <flux:input name="nombre" label="Nombre" :value="old('nombre')" />

        <flux:select name="modalidad" label="Modalidad" placeholder="Selecciona">
            <flux:select.option value="individual" :selected="old('modalidad') == 'individual'">Individual</flux:select.option>
            <flux:select.option value="equipos" :selected="old('modalidad') == 'equipos'">Equipos</flux:select.option>
        </flux:select>

        <flux:input type="number" name="puntos_victoria" label="Puntos por victoria" :value="old('puntos_victoria', 3)" />
        <flux:input type="number" name="puntos_empate" label="Puntos por empate" :value="old('puntos_empate', 1)" />

        <div>
            <flux:label>¿Permite empate?</flux:label>
            <div class="mt-2 flex gap-4 text-sm">
                <label><input type="radio" name="permite_empate" value="1" @checked(old('permite_empate') === '1')> Sí</label>
                <label><input type="radio" name="permite_empate" value="0" @checked(old('permite_empate') === '0')> No</label>
            </div>
            <flux:error name="permite_empate" />
        </div>

        <div class="flex gap-2">
            <flux:button type="submit" variant="primary">Guardar</flux:button>
            <flux:button :href="route('admin.disciplinas.index')">Cancelar</flux:button>
        </div>
    </form>
@endsection
