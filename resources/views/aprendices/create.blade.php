@extends('layouts.app')
@section('content')
<form action="{{ route('aprendices.store') }}" method="POST" class="p-4 shadow bg-white">
    @csrf
    <h3>Nuevo Aprendiz</h3>
    <input type="text" name="nombre" placeholder="Nombres" class="form-control mb-2">
    <input type="text" name="apellido" placeholder="Apellidos" class="form-control mb-2">
    <input type="text" name="documento" placeholder="Documento" class="form-control mb-2">
    
    <label>Asignar Curso:</label>
    <select name="curso_id" class="form-control mb-3">
        @foreach($cursos as $curso)
            <option value="{{ $curso->id }}">
                {{ $curso->programa->area->sede->centro->nombre }} - {{ $curso->nombre }}
            </option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
@endsection