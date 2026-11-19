@extends('layouts.torneogest')

@section('titulo', 'Solicitar inscripción')

@section('encabezado')
    <flux:heading size="xl" level="1">Solicitar inscripción</flux:heading>
    <flux:text class="mb-6">Solo aparecen los torneos con inscripciones abiertas.</flux:text>
@endsection

@section('contenido')
    <form action="{{ route('participante.inscripciones.store') }}" method="POST" class="max-w-lg space-y-6" novalidate>
        @csrf

        <flux:select name="torneo_id" label="Torneo" placeholder="Selecciona">
            @foreach ($torneos as $torneo)
                <flux:select.option value="{{ $torneo->id }}" :selected="old('torneo_id') == $torneo->id">{{ $torneo->nombre }} ({{ $torneo->disciplina->nombre }})</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select name="equipo_id" label="Equipo" placeholder="Selecciona">
            @foreach ($equipos as $equipo)
                <flux:select.option value="{{ $equipo->id }}" :selected="old('equipo_id') == $equipo->id">{{ $equipo->nombre }} ({{ $equipo->disciplina->nombre }})</flux:select.option>
            @endforeach
        </flux:select>

        <div>
            <flux:checkbox name="acepta_reglamento" value="1" label="Acepto el reglamento del torneo" :checked="old('acepta_reglamento')" />
            <flux:error name="acepta_reglamento" />
        </div>

        <div class="flex gap-2">
            <flux:button type="submit" variant="primary">Enviar solicitud</flux:button>
            <flux:button :href="route('participante.inscripciones.index')">Cancelar</flux:button>
        </div>
    </form>
@endsection
