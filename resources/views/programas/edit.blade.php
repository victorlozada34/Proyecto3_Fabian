@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0">Editar Programa: {{ $programa->nombre }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('programas.update', $programa) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre *</label>
                <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                       id="nombre" name="nombre" value="{{ old('nombre', $programa->nombre) }}" required>
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="area_id" class="form-label">Área *</label>
                <select name="area_id" id="area_id" class="form-select @error('area_id') is-invalid @enderror" required>
                    <option value="">-- Seleccione un Área --</option>
                    @foreach ($areas as $area)
                        <option value="{{ $area->id }}" {{ old('area_id', $programa->area_id) == $area->id ? 'selected' : '' }}>
                            {{ $area->sede->centro->nombre }} → {{ $area->sede->nombre }} → {{ $area->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('area_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 pt-2">
                <button type="submit" class="btn btn-warning">Actualizar</button>
                <a href="{{ route('programas.index') }}" class="btn btn-secondary">Volver</a>
            </div>
        </form>
    </div>
</div>
@endsection