
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Programas</h1>
    <a href="{{ route('programas.create') }}" class="btn btn-primary mb-3">Crear Nuevo Programa</a>

@if ($programas->isEmpty())
    <div class="alert alert-info text-center py-4">
        <i class="fas fa-book-open fa-2x mb-2"></i>
        <h5>No hay programas registrados</h5>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Área</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($programas as $programa)
                <tr>
                    <td>{{ $programa->id }}</td>
                    <td>{{ $programa->nombre }}</td>
                    <td>{{ $programa->area->nombre ?? '—' }}</td>
                    <td>
                        <a href="{{ route('programas.show', $programa) }}" class="btn btn-sm btn-info">Ver</a>
                        <a href="{{ route('programas.edit', $programa) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('programas.destroy', $programa) }}" method="POST" style="display:inline"
                              onsubmit="return confirm('¿Eliminar este Programa?\nNo se puede si tiene Cursos asociados.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
</div>
@endsection