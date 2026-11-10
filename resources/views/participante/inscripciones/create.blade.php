@extends('layouts.torneogest')

@section('titulo', 'Solicitar inscripción')

@section('encabezado')
    <h1 class="h3">Solicitar inscripción</h1>
    <p>Solo aparecen los torneos con inscripciones abiertas.</p>
@endsection

@section('contenido')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('participante.inscripciones.store') }}" method="POST" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="torneo_id" class="form-label">Torneo</label>
                        <select id="torneo_id" name="torneo_id" class="form-select @error('torneo_id') is-invalid @enderror">
                            <option value="">Selecciona</option>
                            @foreach ($torneos as $torneo)
                                <option value="{{ $torneo->id }}" @selected(old('torneo_id') == $torneo->id)>{{ $torneo->nombre }} ({{ $torneo->disciplina->nombre }})</option>
                            @endforeach
                        </select>
                        @error('torneo_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="equipo_id" class="form-label">Equipo</label>
                        <select id="equipo_id" name="equipo_id" class="form-select @error('equipo_id') is-invalid @enderror">
                            <option value="">Selecciona</option>
                            @foreach ($equipos as $equipo)
                                <option value="{{ $equipo->id }}" @selected(old('equipo_id') == $equipo->id)>{{ $equipo->nombre }} ({{ $equipo->disciplina->nombre }})</option>
                            @endforeach
                        </select>
                        @error('equipo_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input @error('acepta_reglamento') is-invalid @enderror" type="checkbox" id="acepta_reglamento" name="acepta_reglamento" value="1" @checked(old('acepta_reglamento'))>
                            <label class="form-check-label" for="acepta_reglamento">Acepto el reglamento del torneo</label>
                            @error('acepta_reglamento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Enviar solicitud</button>
                    <a href="{{ route('participante.inscripciones.index') }}" class="btn btn-outline-primary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
