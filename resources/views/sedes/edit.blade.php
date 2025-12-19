@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0">Editar Sede: {{ $sede->nombre }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('sedes.update', $sede) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre *</label>
                <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                       id="nombre" name="nombre" value="{{ old('nombre', $sede->nombre) }}" required>
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="centro_id" class="form-label">Centro *</label>
                <select name="centro_id" id="centro_id" class="form-select @error('centro_id') is-invalid @enderror" required>
                    <option value="">-- Seleccione un Centro --</option>
                    @foreach ($centros as $centro)
                        <option value="{{ $centro->id }}" {{ old('centro_id', $sede->centro_id) == $centro->id ? 'selected' : '' }}>
                            {{ $centro->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('centro_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 pt-2">
                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="{{ route('sedes.index') }}" class="btn btn-secondary">Volver</a>
            </div>
        </form>
    </div>
</div>
@endsection