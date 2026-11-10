@extends('layouts.torneogest')

@section('titulo', 'Confirmar contraseña')

@section('contenido')
    <h1 class="h3">Confirmar contraseña</h1>
    <p>Por seguridad, escribe tu contraseña para continuar.</p>

    <form method="POST" action="{{ route('password.confirm.store') }}" class="col-md-5">
        @csrf
        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required autofocus>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Confirmar</button>
    </form>
@endsection
