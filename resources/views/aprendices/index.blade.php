@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Aprendices</h1>
    <a href="{{ route('aprendices.create') }}" class="btn btn-primary mb-3">Crear Nuevo Aprendiz</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Documento</th>
                <th>Curso</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($aprendices as $aprendiz)
                <tr>
                    <td>{{ $aprendiz->id }}</td>
                    <td>{{ $aprendiz->nombre }} {{ $aprendiz->apellido }}</td>
                    <td>{{ $aprendiz->documento }}</td>
                    <td>{{ $aprendiz->curso->nombre ?? '—' }}</td>
                    <td>
                        <a href="{{ route('aprendices.show', $aprendiz) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('aprendices.edit', $aprendiz) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('aprendices.destroy', $aprendiz) }}" method="POST" style="display:inline;">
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