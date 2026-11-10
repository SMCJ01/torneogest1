@extends('layouts.torneogest')

@section('titulo', 'Verificar correo')

@section('contenido')
    <h1 class="h3">Verifica tu correo</h1>
    <p>Te enviamos un enlace a tu correo. Haz clic en él para verificar tu cuenta.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">Se envió un nuevo enlace de verificación a tu correo.</div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-primary">Reenviar correo</button>
    </form>
    <form method="POST" action="{{ route('logout') }}" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-secondary">Cerrar sesión</button>
    </form>
@endsection
