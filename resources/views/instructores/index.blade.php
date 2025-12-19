@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Instructores</h1>
    <a href="{{ route('instructores.create') }}" class="btn btn-primary mb-3">Crear Nuevo Instructor</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Documento</th>
                <th>Nombre Completo</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($instructores as $instructore)
                <tr>
                    <td>{{ $instructore->id }}</td>
                    <td>{{ $instructore->documento }}</td>
                    <td>{{ $instructore->nombre }} {{ $instructore->apellido }}</td>
                    <td>{{ $instructore->correo }}</td>
                    <td>{{ $instructore->telefono ?: 'N/A' }}</td>
                    <td>
                        <a href="{{ route('instructores.show', $instructore) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('instructores.edit', $instructore) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('instructores.destroy', $instructore) }}" method="POST" style="display:inline;">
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