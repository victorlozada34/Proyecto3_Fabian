@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Crear Nuevo Instructor</h1>
    <form action="{{ route('instructores.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" placeholder="Nombres" required>
        </div>
        <div class="mb-3">
            <label for="apellido" class="form-label">Apellido *</label>
            <input type="text" name="apellido" class="form-control" placeholder="Apellidos" required>
        </div>
        <div class="mb-3">
            <label for="documento" class="form-label">Documento *</label>
            <input type="text" name="documento" class="form-control" placeholder="Documento" required>
        </div>
        <div class="mb-3">
            <label for="correo" class="form-label">Correo *</label>
            <input type="email" name="correo" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono (opcional)</label>
            <input type="text" name="telefono" class="form-control" placeholder="Teléfono">
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('instructores.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection