@extends('layouts.torneogest')

@section('titulo', 'Notificaciones')

@section('encabezado')
    <h1 class="h3">Notificaciones</h1>
    <p>Configura cómo y cuándo recibir los recordatorios de tus partidos.</p>
@endsection

@section('contenido')
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Preferencias</h2>
                    <form action="{{ route('participante.notificaciones.update') }}" method="POST" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="activos" class="form-label">Recordatorios</label>
                            <select id="activos" name="activos" class="form-select @error('activos') is-invalid @enderror">
                                <option value="1" @selected(old('activos', $preferencia['activos'] ? '1' : '0') === '1')>Activados</option>
                                <option value="0" @selected(old('activos', $preferencia['activos'] ? '1' : '0') === '0')>Desactivados</option>
                            </select>
                            @error('activos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="canal" class="form-label">Canal</label>
                            <select id="canal" name="canal" class="form-select @error('canal') is-invalid @enderror">
                                <option value="correo" @selected(old('canal', $preferencia['canal']) === 'correo')>Correo electrónico</option>
                                <option value="push" @selected(old('canal', $preferencia['canal']) === 'push')>Notificación push</option>
                            </select>
                            @error('canal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="anticipacion" class="form-label">Anticipación (horas)</label>
                            <input type="number" id="anticipacion" name="anticipacion" value="{{ old('anticipacion', $preferencia['anticipacion']) }}" class="form-control @error('anticipacion') is-invalid @enderror">
                            @error('anticipacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar preferencias</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <h2 class="h5">Notificaciones recientes</h2>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Mensaje</th>
                            <th>Canal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recientes as $notificacion)
                            <tr>
                                <td>{{ $notificacion['fecha'] }}</td>
                                <td>{{ $notificacion['mensaje'] }}</td>
                                <td>{{ $notificacion['canal'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
