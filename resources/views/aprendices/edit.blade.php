@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0">Editar Aprendiz: {{ $aprendiz->nombre }} {{ $aprendiz->apellido }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('aprendices.update', $aprendiz) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombres *</label>
                    <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                           id="nombre" name="nombre" value="{{ old('nombre', $aprendiz->nombre) }}" required>
                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="apellido" class="form-label">Apellidos *</label>
                    <input type="text" class="form-control @error('apellido') is-invalid @enderror" 
                           id="apellido" name="apellido" value="{{ old('apellido', $aprendiz->apellido) }}" required>
                    @error('apellido')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="documento" class="form-label">Documento *</label>
                <input type="text" class="form-control @error('documento') is-invalid @enderror" 
                       id="documento" name="documento" value="{{ old('documento', $aprendiz->documento) }}" required>
                @error('documento')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="curso_id" class="form-label">Curso *</label>
                <select name="curso_id" id="curso_id" class="form-select @error('curso_id') is-invalid @enderror" required>
                    <option value="">-- Seleccione un Curso --</option>
                    @foreach ($cursos as $curso)
                        <option value="{{ $curso->id }}" {{ old('curso_id', $aprendiz->curso_id) == $curso->id ? 'selected' : '' }}>
                            {{ $curso->programa->area->sede->centro->nombre }} → {{ $curso->programa->nombre }} → {{ $curso->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('curso_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 pt-2">
                <button type="submit" class="btn btn-warning"> Actualizar</button>
                <a href="{{ route('aprendices.index') }}" class="btn btn-secondary"> Volver</a>
            </div>
        </form>
    </div>
</div>
@endsection