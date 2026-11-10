@extends('layouts.torneogest')

@section('titulo', 'Crear equipo')

@section('encabezado')
    <h1 class="h3">Crear equipo</h1>
    <p>Serás el capitán del equipo.</p>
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
                        <label for="disciplina_id" class="form-label">Disciplina</label>
                        <select id="disciplina_id" name="disciplina_id" class="form-select @error('disciplina_id') is-invalid @enderror">
                            <option value="">Selecciona</option>
                            @foreach ($disciplinas as $disciplina)
                                <option value="{{ $disciplina->id }}" @selected(old('disciplina_id') == $disciplina->id)>{{ $disciplina->nombre }}</option>
                            @endforeach
                        </select>
                        @error('disciplina_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="integrantes" class="form-label">Número de integrantes</label>
                        <input type="number" id="integrantes" name="integrantes" value="{{ old('integrantes') }}" class="form-control @error('integrantes') is-invalid @enderror">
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
