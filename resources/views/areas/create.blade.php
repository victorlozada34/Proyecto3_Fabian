@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0"> Registrar Nueva Área</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('areas.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre del Área *</label>
                <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                       id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="sede_id" class="form-label">Sede *</label>
                <select name="sede_id" id="sede_id" class="form-select @error('sede_id') is-invalid @enderror" required>
                    <option value="">-- Seleccione una Sede --</option>
                    @foreach ($sedes as $sede)
                        <option value="{{ $sede->id }}" {{ old('sede_id') == $sede->id ? 'selected' : '' }}>
                            {{ $sede->centro->nombre }} — {{ $sede->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('sede_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="instructor_id" class="form-label">Instructor Responsable (opcional)</label>
                <select name="instructor_id" id="instructor_id" class="form-select">
                    <option value="">-- Ninguno --</option>
                    @foreach ($instructores as $instructor)
                        <option value="{{ $instructor->id }}" {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}>
                            {{ $instructor->nombre }} {{ $instructor->apellido }} — {{ $instructor->documento }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex gap-2 pt-2">
                <button type="submit" class="btn btn-info"> Guardar Área</button>
                <a href="{{ route('areas.index') }}" class="btn btn-secondary"> Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection