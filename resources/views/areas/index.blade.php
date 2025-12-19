@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Áreas</h1>
    <a href="{{ route('areas.create') }}" class="btn btn-primary mb-3">Crear Nueva Área</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Sede</th>
                <th>Instructor</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($areas as $area)
                <tr>
                    <td>{{ $area->id }}</td>
                    <td>{{ $area->nombre }}</td>
                    <td>{{ $area->sede->nombre }}</td>
                    <td>{{ $area->instructor ? $area->instructor->nombre . ' ' . $area->instructor->apellido : 'Sin asignar' }}</td>
                    <td>
                        <a href="{{ route('areas.show', $area) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('areas.edit', $area) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('areas.destroy', $area) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection