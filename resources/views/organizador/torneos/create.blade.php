@extends('layouts.torneogest')

@section('titulo', 'Crear torneo')

@section('encabezado')
    <h1 class="h3">Crear torneo</h1>
    <p>Define los datos generales y el formato de competencia.</p>
@endsection

@section('contenido')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('organizador.torneos.store') }}" method="POST" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="nombre" class="form-label">Nombre del torneo</label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" class="form-control @error('nombre') is-invalid @enderror">
                        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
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
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea id="descripcion" name="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion') }}</textarea>
                        @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="formato" class="form-label">Formato de competencia</label>
                        <select id="formato" name="formato" class="form-select @error('formato') is-invalid @enderror">
                            <option value="">Selecciona</option>
                            @foreach ($formatos as $valor => $etiqueta)
                                <option value="{{ $valor }}" @selected(old('formato') === $valor)>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                        @error('formato') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="max_equipos" class="form-label">Número máximo de equipos</label>
                        <input type="number" id="max_equipos" name="max_equipos" value="{{ old('max_equipos', 8) }}" class="form-control @error('max_equipos') is-invalid @enderror">
                        @error('max_equipos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="fecha_inicio" class="form-label">Fecha de inicio</label>
                        <input type="date" id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio') }}" class="form-control @error('fecha_inicio') is-invalid @enderror">
                        @error('fecha_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="fecha_fin" class="form-label">Fecha de fin</label>
                        <input type="date" id="fecha_fin" name="fecha_fin" value="{{ old('fecha_fin') }}" class="form-control @error('fecha_fin') is-invalid @enderror">
                        @error('fecha_fin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label d-block">Visibilidad</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('visibilidad') is-invalid @enderror" type="radio" id="publico" name="visibilidad" value="publico" @checked(old('visibilidad', 'publico') === 'publico')>
                            <label class="form-check-label" for="publico">Público</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input @error('visibilidad') is-invalid @enderror" type="radio" id="privado" name="visibilidad" value="privado" @checked(old('visibilidad') === 'privado')>
                            <label class="form-check-label" for="privado">Privado</label>
                        </div>
                        @error('visibilidad') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Crear torneo</button>
                    <a href="{{ route('organizador.torneos.index') }}" class="btn btn-outline-primary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
