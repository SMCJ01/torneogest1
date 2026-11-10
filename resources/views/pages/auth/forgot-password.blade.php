@extends('layouts.torneogest')

@section('titulo', 'Recuperar contraseña')

@section('contenido')
    <h1 class="h3">Recuperar contraseña</h1>
    <p>Escribe tu correo y te enviaremos un enlace para cambiar tu contraseña.</p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="col-md-5">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Enviar enlace</button>
    </form>

    <p class="mt-3"><a href="{{ route('login') }}">Volver a iniciar sesión</a></p>
@endsection
