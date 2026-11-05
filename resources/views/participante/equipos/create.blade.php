@extends('layouts.torneogest')

@section('titulo', 'Crear equipo')

@section('encabezado')
    <h1 class="h3">Crear equipo</h1>
    <p>Serás el capitán del equipo. Agrega a los integrantes por su correo registrado.</p>
@endsection

@section('contenido')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('participante.equipos.store') }}" method="POST" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre del equipo</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" class="form-control @error('nombre') is-invalid @enderror">
                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="disciplina" class="form-label">Disciplina</label>
                        <select id="disciplina" name="disciplina" class="form-select @error('disciplina') is-invalid @enderror">
                            <option value="">Selecciona</option>
                            @foreach ($disciplinas as $disciplina)
                                <option value="{{ $disciplina }}" @selected(old('disciplina') === $disciplina)>{{ $disciplina }}</option>
                            @endforeach
                        </select>
                        @error('disciplina') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="logo" class="form-label">URL del logo (opcional)</label>
                        <input type="url" id="logo" name="logo" value="{{ old('logo') }}" class="form-control @error('logo') is-invalid @enderror">
                        @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="integrantes" class="form-label">Correos de los integrantes (uno por línea)</label>
                        <textarea id="integrantes" name="integrantes" rows="4" class="form-control @error('integrantes') is-invalid @enderror">{{ old('integrantes') }}</textarea>
                        @error('integrantes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Crear equipo</button>
                    <a href="{{ route('participante.equipos.index') }}" class="btn btn-outline-primary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
