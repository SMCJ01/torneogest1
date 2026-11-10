@extends('layouts.torneogest')

@section('titulo', 'Verificación en dos pasos')

@section('contenido')
    <h1 class="h3">Verificación en dos pasos</h1>
    <p>Escribe el código de tu aplicación de autenticación o, si no la tienes, uno de tus códigos de recuperación.</p>

    <form method="POST" action="{{ route('two-factor.login.store') }}" class="col-md-5">
        @csrf
        <div class="mb-3">
            <label for="code" class="form-label">Código de 6 dígitos</label>
            <input type="text" id="code" name="code" class="form-control @error('code') is-invalid @enderror" autocomplete="one-time-code" autofocus>
            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="recovery_code" class="form-label">O código de recuperación</label>
            <input type="text" id="recovery_code" name="recovery_code" class="form-control @error('recovery_code') is-invalid @enderror">
            @error('recovery_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Continuar</button>
    </form>
@endsection
