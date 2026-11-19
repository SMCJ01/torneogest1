@extends('layouts.torneogest')

@section('titulo', 'Crear torneo')

@section('encabezado')
    <flux:heading size="xl" level="1">Crear torneo</flux:heading>
    <flux:text class="mb-6">Define los datos generales y el formato de competencia.</flux:text>
@endsection

@section('contenido')
    <form action="{{ route('organizador.torneos.store') }}" method="POST" class="max-w-lg space-y-6" novalidate>
        @csrf

        <flux:input name="nombre" label="Nombre del torneo" :value="old('nombre')" />

        <flux:select name="disciplina_id" label="Disciplina" placeholder="Selecciona">
            @foreach ($disciplinas as $disciplina)
                <flux:select.option value="{{ $disciplina->id }}" :selected="old('disciplina_id') == $disciplina->id">{{ $disciplina->nombre }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:textarea name="descripcion" label="Descripción" rows="3">{{ old('descripcion') }}</flux:textarea>

        <flux:select name="formato" label="Formato de competencia" placeholder="Selecciona">
            @foreach ($formatos as $valor => $etiqueta)
                <flux:select.option value="{{ $valor }}" :selected="old('formato') == $valor">{{ $etiqueta }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input type="number" name="max_equipos" label="Número máximo de equipos" :value="old('max_equipos', 8)" />
        <flux:input type="date" name="fecha_inicio" label="Fecha de inicio" :value="old('fecha_inicio')" />
        <flux:input type="date" name="fecha_fin" label="Fecha de fin" :value="old('fecha_fin')" />

        <div>
            <flux:label>Visibilidad</flux:label>
            <div class="mt-2 flex gap-4 text-sm">
                <label><input type="radio" name="visibilidad" value="publico" @checked(old('visibilidad', 'publico') === 'publico')> Público</label>
                <label><input type="radio" name="visibilidad" value="privado" @checked(old('visibilidad') === 'privado')> Privado</label>
            </div>
            <flux:error name="visibilidad" />
        </div>

        <div class="flex gap-2">
            <flux:button type="submit" variant="primary">Crear torneo</flux:button>
            <flux:button :href="route('organizador.torneos.index')">Cancelar</flux:button>
        </div>
    </form>
@endsection
