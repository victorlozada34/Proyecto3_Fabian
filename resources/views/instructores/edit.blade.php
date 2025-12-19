@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0">Editar Instructor: {{ $instructore->nombre }} {{ $instructore->apellido }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('instructores.update', $instructore) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nombre" class="form-label">Nombres *</label>
                    <input type="text" class="form-control @error('nombre') is-invalid @enderror"
                           id="nombre" name="nombre" value="{{ old('nombre', $instructore->nombre) }}" required>
                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="apellido" class="form-label">Apellidos *</label>
                    <input type="text" class="form-control @error('apellido') is-invalid @enderror"
                           id="apellido" name="apellido" value="{{ old('apellido', $instructore->apellido) }}" required>
                    @error('apellido')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="documento" class="form-label">Documento *</label>
                <input type="text" class="form-control @error('documento') is-invalid @enderror"
                       id="documento" name="documento" value="{{ old('documento', $instructore->documento) }}" required>
                @error('documento')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="correo" class="form-label">Correo Electrónico (opcional)</label>
                <input type="email" class="form-control @error('correo') is-invalid @enderror"
                       id="correo" name="correo" value="{{ old('correo', $instructore->correo) }}">
                @error('correo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="telefono" class="form-label">Teléfono (opcional)</label>
                <input type="text" class="form-control" id="telefono" name="telefono" value="{{ old('telefono', $instructore->telefono) }}">
            </div>

            <div class="d-flex gap-2 pt-2">
                <button type="submit" class="btn btn-warning">Actualizar</button>
                <a href="{{ route('instructores.index') }}" class="btn btn-secondary">Volver</a>
            </div>
        </form>
    </div>
</div>
@endsection