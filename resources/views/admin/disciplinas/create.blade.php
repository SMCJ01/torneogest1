@extends('layouts.torneogest')

@section('titulo', 'Nueva disciplina')

@section('encabezado')
    <h1 class="h3">Nueva disciplina</h1>
    <p>Define el deporte o juego y sus reglas de puntuación.</p>
@endsection

@section('contenido')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.disciplinas.store') }}" method="POST" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" class="form-control @error('nombre') is-invalid @enderror">
                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="modalidad" class="form-label">Modalidad</label>
                        <select id="modalidad" name="modalidad" class="form-select @error('modalidad') is-invalid @enderror">
                            <option value="">Selecciona</option>
                            <option value="individual" @selected(old('modalidad') === 'individual')>Individual</option>
                            <option value="equipos" @selected(old('modalidad') === 'equipos')>Equipos</option>
                        </select>
                        @error('modalidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="puntos_victoria" class="form-label">Puntos por victoria</label>
                        <input type="number" id="puntos_victoria" name="puntos_victoria" value="{{ old('puntos_victoria', 3) }}" class="form-control @error('puntos_victoria') is-invalid @enderror">
                        @error('puntos_victoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="puntos_empate" class="form-label">Puntos por empate</label>
                        <input type="number" id="puntos_empate" name="puntos_empate" value="{{ old('puntos_empate', 1) }}" class="form-control @error('puntos_empate') is-invalid @enderror">
                        @error('puntos_empate') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label d-block">¿Permite empate?</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('permite_empate') is-invalid @enderror" type="radio" id="empate_si" name="permite_empate" value="1" @checked(old('permite_empate') === '1')>
                            <label class="form-check-label" for="empate_si">Sí</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('permite_empate') is-invalid @enderror" type="radio" id="empate_no" name="permite_empate" value="0" @checked(old('permite_empate') === '0')>
                            <label class="form-check-label" for="empate_no">No</label>
                        </div>
                        @error('permite_empate') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="{{ route('admin.disciplinas.index') }}" class="btn btn-outline-primary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
