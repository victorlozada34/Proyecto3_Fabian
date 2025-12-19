@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Sedes</h1>
    <a href="{{ route('sedes.create') }}" class="btn btn-primary mb-3">Crear Nueva Sede</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Centro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sedes as $sede)
                <tr>
                    <td>{{ $sede->id }}</td>
                    <td>{{ $sede->nombre }}</td>
                    <td>{{ $sede->centro->nombre }}</td>
                    <td>
                        <a href="{{ route('sedes.show', $sede) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('sedes.edit', $sede) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('sedes.destroy', $sede) }}" method="POST" style="display:inline;">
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