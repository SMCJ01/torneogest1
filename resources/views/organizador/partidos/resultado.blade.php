@extends('layouts.torneogest')

@section('titulo', 'Registrar resultado')

@section('encabezado')
    <flux:heading size="xl" level="1">Registrar resultado</flux:heading>
    <flux:text class="mb-6">{{ $partido->torneo->nombre }} - {{ \Carbon\Carbon::parse($partido->fecha)->format('d/m/Y H:i') }} - {{ $partido->sede }}</flux:text>
@endsection

@section('contenido')
    <form action="{{ route('organizador.partidos.guardar-resultado', $partido->id) }}" method="POST" class="max-w-lg space-y-6" novalidate>
        @csrf

        <flux:input type="number" name="goles_local" label="{{ $partido->local->nombre }} (local)" :value="old('goles_local')" />
        <flux:input type="number" name="goles_visitante" label="{{ $partido->visitante->nombre }} (visitante)" :value="old('goles_visitante')" />
        <flux:textarea name="observaciones" label="Observaciones" rows="3">{{ old('observaciones') }}</flux:textarea>

        <div class="flex gap-2">
            <flux:button type="submit" variant="primary">Guardar resultado</flux:button>
            <flux:button :href="route('organizador.partidos.index')">Cancelar</flux:button>
        </div>
    </form>
@endsection
