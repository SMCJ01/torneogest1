@extends('layouts.torneogest')

@section('titulo', 'Notificaciones')

@section('encabezado')
    <flux:heading size="xl" level="1">Notificaciones</flux:heading>
    <flux:text class="mb-6">Configura cómo y cuándo recibir los recordatorios de tus partidos.</flux:text>
@endsection

@section('contenido')
    <form action="{{ route('participante.notificaciones.update') }}" method="POST" class="max-w-lg space-y-6" novalidate>
        @csrf

        <flux:select name="activos" label="Recordatorios">
            <flux:select.option value="1" :selected="old('activos', $usuario->notif_activos ? '1' : '0') == '1'">Activados</flux:select.option>
            <flux:select.option value="0" :selected="old('activos', $usuario->notif_activos ? '1' : '0') == '0'">Desactivados</flux:select.option>
        </flux:select>

        <flux:select name="canal" label="Canal">
            <flux:select.option value="correo" :selected="old('canal', $usuario->notif_canal) == 'correo'">Correo electrónico</flux:select.option>
            <flux:select.option value="push" :selected="old('canal', $usuario->notif_canal) == 'push'">Notificación push</flux:select.option>
        </flux:select>

        <flux:input type="number" name="anticipacion" label="Anticipación (horas)" :value="old('anticipacion', $usuario->notif_anticipacion)" />

        <flux:button type="submit" variant="primary">Guardar preferencias</flux:button>
    </form>
@endsection
