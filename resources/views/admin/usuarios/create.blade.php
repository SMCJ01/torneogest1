@extends('layouts.torneogest')

@section('titulo', 'Registrar usuario')

@section('encabezado')
    <flux:heading size="xl" level="1">Registrar usuario</flux:heading>
    <flux:text class="mb-6">Crea una cuenta y asígnale un rol.</flux:text>
@endsection

@section('contenido')
    <form action="{{ route('admin.usuarios.store') }}" method="POST" class="max-w-lg space-y-6" novalidate>
        @csrf

        <flux:input name="name" label="Nombre completo" :value="old('name')" />
        <flux:input type="email" name="email" label="Correo electrónico" :value="old('email')" />
        <flux:input name="telefono" label="Teléfono" :value="old('telefono')" />

        <flux:select name="rol" label="Rol" placeholder="Selecciona un rol">
            @foreach ($roles as $valor => $etiqueta)
                <flux:select.option value="{{ $valor }}" :selected="old('rol') == $valor">{{ $etiqueta }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input type="password" name="password" label="Contraseña" />
        <flux:input type="password" name="password_confirmation" label="Confirmar contraseña" />

        <div class="flex gap-2">
            <flux:button type="submit" variant="primary">Guardar</flux:button>
            <flux:button :href="route('admin.usuarios.index')">Cancelar</flux:button>
        </div>
    </form>
@endsection
