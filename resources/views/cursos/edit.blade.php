@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0">Editar Curso: {{ $curso->nombre }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('cursos.update', $curso) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre *</label>
                <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                       id="nombre" name="nombre" value="{{ old('nombre', $curso->nombre) }}" required>
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="programa_id" class="form-label">Programa *</label>
                <select name="programa_id" id="programa_id" class="form-select @error('programa_id') is-invalid @enderror" required>
                    <option value="">-- Seleccione un Programa --</option>
                    @foreach ($programas as $programa)
                        <option value="{{ $programa->id }}" {{ old('programa_id', $curso->programa_id) == $programa->id ? 'selected' : '' }}>
                            {{ $programa->area->sede->centro->nombre }} → {{ $programa->area->nombre }} → {{ $programa->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('programa_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 pt-2">
                <button type="submit" class="btn btn-warning">Actualizar</button>
                <a href="{{ route('cursos.index') }}" class="btn btn-secondary">Volver</a>
            </div>
        </form>
    </div>
</div>
@endsection