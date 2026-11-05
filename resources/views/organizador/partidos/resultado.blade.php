@extends('layouts.torneogest')

@section('titulo', 'Registrar resultado')

@section('encabezado')
    <h1 class="h3">Registrar resultado</h1>
    <p>{{ $partido['ronda'] }} · {{ $partido['fecha'] }} · {{ $partido['sede'] }}</p>
@endsection

@section('contenido')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('organizador.partidos.guardar-resultado', $partido['id']) }}" method="POST" novalidate>
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="goles_local" class="form-label">{{ $partido['local'] }} (local)</label>
                        <input type="number" id="goles_local" name="goles_local" value="{{ old('goles_local') }}" class="form-control @error('goles_local') is-invalid @enderror">
                        @error('goles_local') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-2 text-center fw-bold fs-4">vs</div>
                    <div class="col-md-5">
                        <label for="goles_visitante" class="form-label">{{ $partido['visitante'] }} (visitante)</label>
                        <input type="number" id="goles_visitante" name="goles_visitante" value="{{ old('goles_visitante') }}" class="form-control @error('goles_visitante') is-invalid @enderror">
                        @error('goles_visitante') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <textarea id="observaciones" name="observaciones" rows="3" class="form-control @error('observaciones') is-invalid @enderror">{{ old('observaciones') }}</textarea>
                        @error('observaciones') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar resultado</button>
                    <a href="{{ route('organizador.partidos.index') }}" class="btn btn-outline-primary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
