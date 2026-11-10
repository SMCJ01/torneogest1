@extends('layouts.torneogest')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <h1 class="h3">Iniciar sesión</h1>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="col-md-5">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" id="remember" name="remember" class="form-check-input">
            <label for="remember" class="form-check-label">Recordarme</label>
        </div>
        <button type="submit" class="btn btn-primary">Ingresar</button>
    </form>

    <p class="mt-3">
        <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a><br>
        ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a>
    </p>
@endsection
