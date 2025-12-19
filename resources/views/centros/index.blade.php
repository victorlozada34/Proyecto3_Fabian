@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Centros de Formación</h1>
    <a href="{{ route('centros.create') }}" class="btn btn-primary mb-3">Crear Nuevo Centro</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Sedes</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($centros as $centro)
                <tr>
                    <td>{{ $centro->id }}</td>
                    <td>{{ $centro->nombre }}</td>
                    <td>{{ $centro->sedes_count }}</td>
                    <td>
                        <a href="{{ route('centros.show', $centro) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('centros.edit', $centro) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('centros.destroy', $centro) }}" method="POST" style="display:inline;">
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