@extends('layouts.torneogest')

@section('titulo', 'Notificaciones')

@section('encabezado')
    <h1 class="h3">Notificaciones</h1>
    <p>Configura cómo y cuándo recibir los recordatorios de tus partidos.</p>
@endsection

@section('contenido')
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Preferencias</h2>
                    <form action="{{ route('participante.notificaciones.update') }}" method="POST" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="activos" class="form-label">Recordatorios</label>
                            <select id="activos" name="activos" class="form-select @error('activos') is-invalid @enderror">
                                <option value="1" @selected(old('activos', $usuario->notif_activos ? '1' : '0') == '1')>Activados</option>
                                <option value="0" @selected(old('activos', $usuario->notif_activos ? '1' : '0') == '0')>Desactivados</option>
                            </select>
                            @error('activos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="canal" class="form-label">Canal</label>
                            <select id="canal" name="canal" class="form-select @error('canal') is-invalid @enderror">
                                <option value="correo" @selected(old('canal', $usuario->notif_canal) == 'correo')>Correo electrónico</option>
                                <option value="push" @selected(old('canal', $usuario->notif_canal) == 'push')>Notificación push</option>
                            </select>
                            @error('canal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="anticipacion" class="form-label">Anticipación (horas)</label>
                            <input type="number" id="anticipacion" name="anticipacion" value="{{ old('anticipacion', $usuario->notif_anticipacion) }}" class="form-control @error('anticipacion') is-invalid @enderror">
                            @error('anticipacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar preferencias</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
