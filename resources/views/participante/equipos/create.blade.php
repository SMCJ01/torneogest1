@extends('layouts.torneogest')

@section('titulo', 'Crear equipo')

@section('encabezado')
    <flux:heading size="xl" level="1">Crear equipo</flux:heading>
    <flux:text class="mb-6">Serás el capitán del equipo.</flux:text>
@endsection

@section('contenido')
    <form action="{{ route('participante.equipos.store') }}" method="POST" class="max-w-lg space-y-6" novalidate>
        @csrf

        <flux:input name="nombre" label="Nombre del equipo" :value="old('nombre')" />

        <flux:select name="disciplina_id" label="Disciplina" placeholder="Selecciona">
            @foreach ($disciplinas as $disciplina)
                <flux:select.option value="{{ $disciplina->id }}" :selected="old('disciplina_id') == $disciplina->id">{{ $disciplina->nombre }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input type="number" name="integrantes" label="Número de integrantes" :value="old('integrantes')" />

        <div class="flex gap-2">
            <flux:button type="submit" variant="primary">Crear equipo</flux:button>
            <flux:button :href="route('participante.equipos.index')">Cancelar</flux:button>
        </div>
    </form>
@endsection
